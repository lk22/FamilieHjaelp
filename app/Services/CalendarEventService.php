<?php

namespace App\Services;

use App\Contracts\CalendarEventServiceContract;
use App\Contracts\CalendarEventRepositoryContract;
use App\Dto\CreateCalendarEventDto;
use App\Dto\UpdateCalendarEventDto;
use App\Dto\CalendarEventFilterDto;
use App\Dto\CalendarEventResponseDto;

class CalendarEventService implements CalendarEventServiceContract
{
  public function __construct(
    private CalendarEventRepositoryContract $repository
  ) {}

  public function createEvent(CreateCalendarEventDto $dto): ?CalendarEventResponseDto
  {
    $event = $this->repository->store($dto);

    if ($event === null) {
      return null;
    }

    return CalendarEventResponseDto::fromModel($event);
  }

  public function updateEvent(UpdateCalendarEventDto $dto): ?CalendarEventResponseDto
  {
    $success = $this->repository->update($dto);

    if (!$success) {
      return null;
    }

    $event = $this->repository->find($dto->id);

    if ($event === null) {
      return null;
    }

    return CalendarEventResponseDto::fromModel($event);
  }

  public function deleteEvent(string $slug, ?int $familyId = null): bool
  {
    $event = $this->repository->getBySlug($slug, familyId: $familyId);

    if ($event === null) {
      return false;
    }

    return $this->repository->delete($event);
  }

  public function archiveEvent(string $slug, ?int $familyId = null): bool
  {
    $event = $this->repository->getBySlug($slug, familyId: $familyId);

    if ($event === null) {
      return false;
    }

    return $this->repository->archive($event);
  }

  public function getEvent(string $slug): ?CalendarEventResponseDto
  {
    $event = $this->repository->getBySlug($slug);

    if ($event === null) {
      return null;
    }

    return CalendarEventResponseDto::fromModel($event);
  }

  public function getUserEvents(int $userId, ?int $limit = 50, ?int $offset = 0): array
  {
    $events = $this->repository->getByUser($userId, $limit, $offset);

    return array_map(
      fn($event) => CalendarEventResponseDto::fromModel($event),
      $events
    );
  }

  public function getFamilyEvents(int $familyId, ?int $limit = 50, ?int $offset = 0): array
  {
    $events = $this->repository->getByFamily($familyId, $limit, $offset);

    return array_map(
      fn($event) => CalendarEventResponseDto::fromModel($event),
      $events
    );
  }

  public function getEventsByDateRange(string $startDate, string $endDate, ?int $userId = null): array
  {
    $events = $this->repository->getByDateRange($startDate, $endDate, $userId);

    return array_map(
      fn($event) => CalendarEventResponseDto::fromModel($event),
      $events
    );
  }

  public function filterEvents(CalendarEventFilterDto $filterDto): array
  {
    $events = $this->repository->filter($filterDto);

    return array_map(
      fn($event) => CalendarEventResponseDto::fromModel($event),
      $events
    );
  }

  public function getRecurringEvents(string $afterDate): array
  {
    $events = $this->repository->findRecurringEvents($afterDate);

    return array_map(
      fn($event) => CalendarEventResponseDto::fromModel($event),
      $events
    );
  }

  public function countEvents(CalendarEventFilterDto $filterDto): int
  {
    return $this->repository->count($filterDto);
  }
}
