<?php

namespace App\Repositories;

use App\Dto\UpdateNoteDto;
use App\Dto\CreateNoteDto;

use App\Contracts\NoteRepositoryContract;

use App\Models\Note;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class NoteRepository implements NoteRepositoryContract
{
  public function findBySlug(string $slug): Note
  {
    return Note::where('slug', $slug)->firstOrFail();
  }

  public function find(int $noteId): ?Note
  {
    if ($noteId <= 0) {
      return null;
    }
    return Note::find($noteId);
  }

  public function store(CreateNoteDto $note): Note {
    return DB::transaction(function () use ($note) {
      $created = Note::create([
        "user_id" => auth()->user()->id,
        "family_id" => auth()->user()->family_id,
        "family_member_id" => auth()->user()->familyMember?->id,
        "title" => $note->title,
        "slug" => Str::slug($note->title),
        "note_content" => $note->note_content,
        "created_at" => $note->created_at,
        "updated_at" => $note->updated_at,
        "is_important" => $note->is_important ?? false,
        "locale" => $note->locale,
        "type" => $note->type
      ]);
      $created->attachedMembers()->sync($note->family_member_ids);
      $created->attachedChildren()->sync($note->family_child_ids);
      return $created;
    });
  }

  public function update(UpdateNoteDto $note): bool {
    $noteModel = Note::find($note->id);

    if ( ! $noteModel ) {
      return false;
    }

    return DB::transaction(function () use ($note, $noteModel) {
      $noteModel->update([
        "title" => $note->title,
        "slug" => Str::slug($note->title),
        "note_content" => $note->note_content,
        "type" => $note->type,
        "updated_at" => now(),
      ]);
      if ($note->family_member_ids !== null) {
        $noteModel->attachedMembers()->sync($note->family_member_ids);
      }
      if ($note->family_child_ids !== null) {
        $noteModel->attachedChildren()->sync($note->family_child_ids);
      }
      return true;
    });
  }

  public function delete(int $noteId): bool {
    // Get note first to check if it exists
    $note = Note::find($noteId);

    // Return false if note doesn't exist
    return $note !== null && $note->delete();
  }

  public function archive(int $noteId): bool {
    // Get note first to check if it exists
    $note = Note::find($noteId);

    // Return false if note doesn't exist
    return $note !== null && Note::where('id', $noteId)->update(['is_archived' => true]);
  }

  public function restoreArchived(int $noteId): bool {
    // Get note first to check if it exists
    $note = Note::find($noteId);

    // Return false if note doesn't exist
    return $note !== null && Note::where('id', $noteId)->update(['is_archived' => false]);
  }
}
