<?php

namespace App\Contracts;

use App\Models\FamilyAssignment;

interface FamilyAssignmentServiceContract
{
    public function getFamilyAssignments(int $familyId, bool $includeArchived = false, bool $isImportant = false): array;

    public function getCalendarEventsForFamily(int $familyId): array;

    public function getMembersForFamily(int $familyId): array;

    public function getAssignment(int $assignmentId, int $familyId): ?FamilyAssignment;

    public function createAssignment(array $attributes): FamilyAssignment;

    public function updateAssignment(FamilyAssignment $assignment, array $attributes): bool;

    public function deleteAssignment(FamilyAssignment $assignment): bool;

    public function toggleCompleted(FamilyAssignment $assignment): bool;

    public function toggleArchived(FamilyAssignment $assignment): bool;
}
