<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;

class NotePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
    }

    /**
     * Make sure that a user can see the same Note depeding on the same family it belongs to
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function view(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }

    /**
     * Create note policy
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return Auth::check();
    }

    /**
     * Edit Note policy
     * Make sure that a user can edit the Note only if they belong to the same family
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function edit(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }

    /**
     * Make sure that a user can update the Note only if they are the owner
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function update(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }

    /**
     * Delete Note policy
     * Make sure that a user can delete the Note only if they belong to the same family
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function delete(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }

    /**
     * Restore Note policy
     * Make sure that a user can restore the Note only if they belong to the same family
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function restore(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }

    /**
     * Archive Note policy
     * Make sure that a user can archive the Note only if they belong to the same family
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function archive(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }

    /**
     * Force Delete Note policy
     * Make sure that a user can force delete the Note only if they belong to the same family
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function forceDelete(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }

    /**
     * Restore Archived Note policy
     * Make sure that a user can restore the archived Note only if they belong to the same family
     *
     * @param User $user
     * @param Note $note
     * @return bool
     */
    public function restoreArchived(User $user, Note $note): bool
    {
        return $user->family_id !== null
            && $note->family_id !== null
            && (string) $user->family_id === (string) $note->family_id;
    }
}
