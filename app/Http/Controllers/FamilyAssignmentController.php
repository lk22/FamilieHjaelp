<?php

namespace App\Http\Controllers;

use App\Contracts\FamilyAssignmentServiceContract;
use App\Http\Requests\CreateFamilyAssignmentRequest;
use App\Http\Requests\UpdateFamilyAssignmentRequest;
use App\Models\FamilyAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

use Illuminate\Support\Facades\Gate;

class FamilyAssignmentController extends Controller
{
    public function __construct(
        private FamilyAssignmentServiceContract $assignmentService,
    ) {}

    public function index(Request $request): Response
    {
        $familyId = $this->familyId($request);
        $isImportant = $request->query('is_important', false) ?? false;

        $assignments = $this->assignmentService->getFamilyAssignments($familyId, includeArchived: true, isImportant: $isImportant);
        // $assignments = $this->assignmentService->getFamilyAssignments($familyId, includeArchived: true);

        return inertia('Profile/Assignments/Index', [
            ...$this->formOptions($familyId),
            'assignments' => array_map(fn (FamilyAssignment $assignment) => $assignment->toArray(), $assignments),
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', FamilyAssignment::class);
        return inertia('Profile/Assignments/Create', $this->formOptions($this->familyId($request)));
    }

    public function store(CreateFamilyAssignmentRequest $request): RedirectResponse
    {
        $familyId = $this->familyId($request);
        $validated = $request->validated();

        $assignment = $this->assignmentService->createAssignment([
            ...$validated,
            'user_id' => $request->user()->id,
            'family_id' => $familyId,
        ]);

        return redirect()->route('profile.assignments.show', $assignment);
    }

    public function show(Request $request, int $assignment): Response
    {
        $assignment = $this->findAssignment($request, $assignment);

        abort_if($assignment === null, 403);

        Gate::authorize('view', $assignment);

        return inertia('Profile/Assignments/Show', [
            ...$this->formOptions($this->familyId($request)),
            'assignment' => $assignment->toArray(),
        ]);
    }

    public function edit(Request $request, int $assignment): Response
    {
        $familyId = $this->familyId($request);
        $assignment = $this->assignmentService->getAssignment($assignment, $familyId);

        abort_if($assignment === null, 404);

        Gate::authorize('update', $assignment);

        return inertia('Profile/Assignments/Edit', [
            ...$this->formOptions($familyId),
            'assignment' => $assignment->toArray(),
        ]);
    }

    public function update(UpdateFamilyAssignmentRequest $request, int $assignment): RedirectResponse
    {
        $familyId = $this->familyId($request);
        $assignment = $this->assignmentService->getAssignment($assignment, $familyId);
        abort_if($assignment === null, 404);

        Gate::authorize('update', $assignment);

        $updated = $this->assignmentService->updateAssignment(
            $assignment,
            $request->validated(),
        );

        abort_unless($updated, 500, 'Could not update assignment.');

        return redirect()->route('profile.assignments.show', $assignment);
    }

    public function destroy(Request $request, int $assignment): RedirectResponse
    {
        $assignment = $this->findAssignment($request, $assignment);

        Gate::authorize('delete', $assignment);

        $deleted = $this->assignmentService->deleteAssignment($assignment);
        abort_unless($deleted, 500, 'Could not delete assignment.');

        return redirect()->route('profile.assignments.index');
    }

    public function toggleCompleted(Request $request, int $assignment): RedirectResponse
    {
        $assignment = $this->findAssignment($request, $assignment);

        abort_if($assignment === null, 404);
        Gate::authorize('toggleCompleted', $assignment);

        $updated = $this->assignmentService->toggleCompleted($assignment);
        abort_unless($updated, 500, 'Could not update assignment completion.');

        return back();
    }

    public function toggleArchived(Request $request, int $assignment): RedirectResponse
    {
        $assignment = $this->findAssignment($request, $assignment);
        $updated = $this->assignmentService->toggleArchived($assignment);

        abort_if($assignment === null, 404);
        Gate::authorize('toggleArchived', $assignment);

        abort_unless($updated, 500, 'Could not update assignment archive status.');

        return back();
    }

    /**
     * @return array{calendarEvents: array, members: array}
     */
    private function formOptions(int $familyId): array
    {
        return [
            'calendarEvents' => array_map(
                fn ($event) => $event->toArray(),
                $this->assignmentService->getCalendarEventsForFamily($familyId),
            ),
            'members' => array_map(
                fn ($member) => $member->toArray(),
                $this->assignmentService->getMembersForFamily($familyId),
            ),
        ];
    }

    private function familyId(Request $request): int
    {
        $familyId = $request->user()->family_id;
        abort_if($familyId === null, 403, 'You must belong to a family to manage assignments.');

        return (int) $familyId;
    }

    private function findAssignment(Request $request, int $assignmentId): FamilyAssignment
    {
        $assignment = $this->assignmentService->getAssignment($assignmentId, $this->familyId($request));
        abort_if($assignment === null, 404);

        return $assignment;
    }
}
