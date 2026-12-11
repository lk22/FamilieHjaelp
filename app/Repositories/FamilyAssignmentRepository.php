<?php

namespace App\Repositories;

use App\Contracts\FamilyAssignmentRepositoryContract;
use App\Models\CalendarEvent;
use App\Models\FamilyAssignment;
use App\Models\User;

class FamilyAssignmentRepository implements FamilyAssignmentRepositoryContract
{
    public function getByFamily(int $familyId, bool $includeArchived = false, bool $isImportant = false): array
    {
        return FamilyAssignment::with([
            'calendarEvent:id,title,slug',
            'assignedMember:id,name',
        ])
            ->where('family_id', $familyId)
            ->when(! $includeArchived, fn ($query) => $query->where('is_archived', false))
            ->when($isImportant, fn ($query) => $query->orderByDesc('is_important'))
            ->orderBy('created_at')
            ->get()
            ->all();
    }

    public function getCalendarEventsForFamily(int $familyId): array
    {
        return CalendarEvent::query()
            ->select(['id', 'title', 'start_datetime'])
            ->where('family_id', $familyId)
            ->where('is_archived', false)
            ->orderBy('start_datetime')
            ->get()
            ->all();
    }

    public function getMembersForFamily(int $familyId): array
    {
        return User::query()
            ->select(['id', 'name'])
            ->where('family_id', $familyId)
            ->orderBy('name')
            ->get()
            ->all();
    }

    public function findForFamily(int $assignmentId, int $familyId): ?FamilyAssignment
    {
        return FamilyAssignment::with([
            'calendarEvent:id,title,slug',
            'assignedMember:id,name',
        ])
            ->where('family_id', $familyId)
            ->find($assignmentId);
    }

    public function store(array $attributes): FamilyAssignment
    {
        return FamilyAssignment::create($attributes);
    }

    public function update(FamilyAssignment $assignment, array $attributes): bool
    {
        return $assignment->update($attributes);
    }

    public function delete(FamilyAssignment $assignment): bool
    {
        return (bool) $assignment->delete();
    }

    public function toggleCompleted(FamilyAssignment $assignment): bool
    {
        $isCompleted = ! $assignment->is_completed;

        return $assignment->update([
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? now() : null,
        ]);
    }

    public function toggleArchived(FamilyAssignment $assignment): bool
    {
        $isArchived = ! $assignment->is_archived;

        return $assignment->update([
            'is_archived' => $isArchived,
            'archived_at' => $isArchived ? now() : null,
        ]);
    }
}
