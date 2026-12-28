<?php

namespace App\Contracts;

use App\Dto\UpdateNoteDto;
use App\Dto\CreateNoteDto;
use App\Models\Note;

interface NoteServiceContract {
  public function createNote(CreateNoteDto $note): Note;
  public function updateNote(UpdateNoteDto $note): bool;
  public function deleteNote(int $noteId): bool;
  public function archiveNote(int $noteId): bool;
  public function restoreArchivedNote(int $noteId): bool;
}