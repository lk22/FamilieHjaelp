<?php

namespace App\Contracts;

use App\Models\FamilyAssignment;

interface FamilyAssignmentRepositoryContract
{
    public function getByFamily(int $familyId, bool $includeArchived = false, bool $isImportant = false): array;

    public function getCalendarEventsForFamily(int $familyId): array;

    public function getMembersForFamily(int $familyId): array;

    public function findForFamily(int $assignmentId, int $familyId): ?FamilyAssignment;

    public function store(array $attributes): FamilyAssignment;

    public function update(FamilyAssignment $assignment, array $attributes): bool;

    public function delete(FamilyAssignment $assignment): bool;

    public function toggleCompleted(FamilyAssignment $assignment): bool;

    public function toggleArchived(FamilyAssignment $assignment): bool;
}
