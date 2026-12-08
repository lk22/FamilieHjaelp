<?php

namespace App\Contracts;

use App\Dto\CreateCalendarEventDto;
use App\Dto\UpdateCalendarEventDto;
use App\Dto\CalendarEventFilterDto;
use App\Dto\CalendarEventResponseDto;

interface CalendarEventServiceContract
{
  public function createEvent(CreateCalendarEventDto $dto): ?CalendarEventResponseDto;

  public function updateEvent(UpdateCalendarEventDto $dto): ?CalendarEventResponseDto;

  public function deleteEvent(string $slug, ?int $familyId = null): bool;

  public function archiveEvent(string $slug, ?int $familyId = null): bool;

  public function getEvent(string $slug): ?CalendarEventResponseDto;

  public function getUserEvents(int $userId, ?int $limit = 50, ?int $offset = 0): array;

  public function getFamilyEvents(int $familyId, ?int $limit = 50, ?int $offset = 0): array;

  public function getEventsByDateRange(string $startDate, string $endDate, ?int $userId = null): array;

  public function filterEvents(CalendarEventFilterDto $filterDto): array;

  public function getRecurringEvents(string $afterDate): array;

  public function countEvents(CalendarEventFilterDto $filterDto): int;
}
