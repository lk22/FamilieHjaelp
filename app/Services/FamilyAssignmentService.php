<?php

namespace App\Services;

use App\Contracts\FamilyAssignmentRepositoryContract;
use App\Contracts\FamilyAssignmentServiceContract;
use App\Models\FamilyAssignment;

class FamilyAssignmentService implements FamilyAssignmentServiceContract
{
    public function __construct(
        private FamilyAssignmentRepositoryContract $repository,
    ) {}

    public function getFamilyAssignments(int $familyId, bool $includeArchived = false, bool $isImportant = false): array
    {
        return $this->repository->getByFamily($familyId, $includeArchived, $isImportant);
    }

    public function getCalendarEventsForFamily(int $familyId): array
    {
        return $this->repository->getCalendarEventsForFamily($familyId);
    }

    public function getMembersForFamily(int $familyId): array
    {
        return $this->repository->getMembersForFamily($familyId);
    }

    public function getAssignment(int $assignmentId, int $familyId): ?FamilyAssignment
    {
        return $this->repository->findForFamily($assignmentId, $familyId);
    }

    public function createAssignment(array $attributes): FamilyAssignment
    {
        return $this->repository->store($attributes);
    }

    public function updateAssignment(FamilyAssignment $assignment, array $attributes): bool
    {
        return $this->repository->update($assignment, $attributes);
    }

    public function deleteAssignment(FamilyAssignment $assignment): bool
    {
        return $this->repository->delete($assignment);
    }

    public function toggleCompleted(FamilyAssignment $assignment): bool
    {
        return $this->repository->toggleCompleted($assignment);
    }

    public function toggleArchived(FamilyAssignment $assignment): bool
    {
        return $this->repository->toggleArchived($assignment);
    }
}
