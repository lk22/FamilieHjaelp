<?php

namespace App\Policies;

use App\Models\User;
use App\Models\FamilyAssignment;

use Illuminate\Support\Facades\Auth;

class AssignmentPolicy
{
    public function view(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }
    public function viewAny(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }
    public function create(User $user) {
        return Auth::user()->id === $user->id;
    }
    public function update(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }
    public function delete(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }
    public function restore(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }
    public function forceDelete(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }

    public function toggleCompleted(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }

    public function toggleArchived(User $user, FamilyAssignment $assignment) {
        return $user->family_id !== null
            && $assignment->family_id !== null
            && $user->family_id === $assignment->family_id;
    }
}
