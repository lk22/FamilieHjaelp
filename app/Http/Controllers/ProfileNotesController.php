<?php

namespace App\Http\Controllers;
use App\Models\Note;
use App\Models\FamilyChild;
use App\Models\FamilyMember;

use App\Repositories\FamilyMemberRepository;
use App\Services\NoteService;

use Illuminate\Http\Request;
use App\Http\Requests\UpdateNoteRequest;
use App\Http\Requests\CreateNoteRequest;

use App\Dto\UpdateNoteDto;
use App\Dto\CreateNoteDto;

use Illuminate\Support\Facades\Gate;

class ProfileNotesController extends Controller
{

    public function __construct(
        private FamilyMemberRepository $familyMemberRepository,
        private NoteService $noteService
    ) {}

    /**
     *
     * Display a listing of the profile notes.
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $familyMember = $this->familyMemberRepository->findByUserId($request->user()->id);
        $familyId = $request->user()->family_id;
        abort_if($familyId === null, 403);
        $notes = Note::where('family_id', $familyId)->get();
        return inertia('Profile/Notes/Index', [
            'family' => $familyMember,
            'notes' => $notes,
        ]);
    }

    public function show(Note $note)
    {
        Gate::authorize('view', $note);
        $note->load(['attachedMembers', 'attachedChildren']);

        return inertia('Profile/Notes/Show', [
            'note' => [
                "id" => $note->id,
                "title" => $note->title,
                "slug" => $note->slug,
                "note_content" => $note->note_content,
                "created_at" => \Carbon\Carbon::parse($note->created_at)->format('d/m-Y'),
                "formattedCreatedAt" => \Carbon\Carbon::parse($note->created_at)->diffForHumans(),
                "formattedUpdatedAt" => \Carbon\Carbon::parse($note->updated_at)->diffForHumans(),
                "family_member_id" => $note->family_member_id,
                "user_id" => $note->user_id,
                "created_by_member" => $note->member->name ?? null,
                "is_archived" => $note->is_archived,
                "attached_members" => $note->attachedMembers->map(fn (FamilyMember $member) => ['id' => $member->id, 'name' => $member->name])->values(),
                "attached_children" => $note->attachedChildren->map(fn (FamilyChild $child) => ['id' => $child->id, 'name' => $child->name])->values(),
            ],
            'familyMember' => $note->familyMember
        ]);
    }

    public function create(Request $request)
    {
        Gate::authorize('create', Note::class);
        return inertia('Profile/Notes/Create', $this->personOptions($request));
    }

    public function edit(Note $note)
    {
        Gate::authorize('edit', $note);
        $note->load(['attachedMembers', 'attachedChildren']);

        return inertia('Profile/Notes/Edit', [
            ...$this->personOptions(request()),
            'note' => [
                ...$note->only('title', 'slug', 'note_content', 'type'),
                'family_member_ids' => $note->attachedMembers->modelKeys(),
                'family_child_ids' => $note->attachedChildren->modelKeys(),
            ],
        ]);
    }

    /**
     * Storing a new profile note
     *
     * @param CreateNoteRequest $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function store(CreateNoteRequest $request): \Illuminate\Http\RedirectResponse | \Illuminate\Http\JsonResponse
    {
        Gate::authorize('create', Note::class);
        abort_if($request->user()->family_id === null, 403);

        $createNoteDto = new CreateNoteDto(
            title: $request->input('title'),
            note_content: $request->input('note_content'),
            created_at: now(),
            updated_at: now(),
            type: $request->input('type') ?: 'general',
            locale: $request->input('locale') ?? env('APP_LOCALE'),
            is_important: false,
            is_archived: false,
            family_member_ids: $request->validated('family_member_ids', []),
            family_child_ids: $request->validated('family_child_ids', []),
        );

        $created = $this->noteService->createNote($createNoteDto);

        if (! $created) {
            return response()->json(['error' => 'Failed to create note']);
        }

        return redirect()->route('profile.notes.show', ['note' => $created]);
    }

    /**
     * Updating Note resource
     *
     * @param UpdateNoteRequest $request
     * @param Note $note
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function update(UpdateNoteRequest $request, Note $note): \Illuminate\Http\RedirectResponse | \Illuminate\Http\JsonResponse
    {
        Gate::authorize('update', $note);

        $updateNoteDto = new UpdateNoteDto(
            id: $note->id,
            title: $request->input('title'),
            note_content: $request->input('note_content'),
            slug: $note->slug,
            updated_at: now(),
            created_at: now(),
            type: $request->input('type', $note->type),
            family_member_ids: $request->validated('family_member_ids'),
            family_child_ids: $request->validated('family_child_ids'),
        );

        if ( ! $this->noteService->updateNote($updateNoteDto) ) {
            return response()->json(['error' => 'Failed to update note'], 500);
        }

        return redirect()->route('profile.notes.show', $note->refresh());
    }

    /**
     * Archiving an existing profile note
     *
     * @param Note $note
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function archive(Note $note): \Illuminate\Http\RedirectResponse | \Illuminate\Http\JsonResponse
    {
        Gate::authorize('archive', $note);

        if ($note->is_archived) {
            return redirect()->route('profile.notes.index');
        }

        if (!$this->noteService->archiveNote($note->id)) {
            return response()->json(['error' => 'Failed to archive note'], 500);
        }

        return redirect()->route('profile.notes.index'); // Redirect to index as per requirement
    }

    /**
     * Deleting an existing profile note
     *
     * @param Note $note
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function destroy(Note $note): \Illuminate\Http\RedirectResponse | \Illuminate\Http\JsonResponse
    {
        Gate::authorize('delete', $note);

        if (!$this->noteService->deleteNote($note->id)) {
            return response()->json(['error' => 'Failed to delete note']);
        }

        return redirect()->route('profile.notes.index'); // Redirect to index as per requirement
    }

    public function restore(Note $note): \Illuminate\Http\RedirectResponse | \Illuminate\Http\JsonResponse
    {
        Gate::authorize('restore', $note);

        if (!$this->noteService->restoreArchivedNote($note->id)) {
            return response()->json(['error' => 'Failed to restore note']);
        }

        return redirect()->route('profile.notes.index'); // Redirect to index as per requirement
    }

    private function personOptions(Request $request): array
    {
        $familyId = $request->user()->family_id;
        abort_if($familyId === null, 403);

        return [
            'familyMembers' => FamilyMember::where('family_id', $familyId)->orderBy('name')->get(['id', 'name'])
                ->map(fn (FamilyMember $member) => ['id' => $member->id, 'name' => $member->name])->values(),
            'familyChildren' => FamilyChild::where('family_id', $familyId)->orderBy('name')->get(['id', 'name'])
                ->map(fn (FamilyChild $child) => ['id' => $child->id, 'name' => $child->name])->values(),
        ];
    }
}