<?php

namespace App\Contracts;

use App\Dto\CreateCalendarEventDto;
use App\Dto\UpdateCalendarEventDto;
use App\Dto\CalendarEventFilterDto;
use App\Models\CalendarEvent;

interface CalendarEventRepositoryContract
{
  public function store(CreateCalendarEventDto $dto): ?CalendarEvent;

  public function find(int $eventId): ?CalendarEvent;

  public function update(UpdateCalendarEventDto $dto): bool;

  public function delete(CalendarEvent $event): bool;

  public function archive(CalendarEvent $event): bool;

  public function getBySlug(string $slug, ?int $limit = 50, ?int $offset = 0, $isArchived = false, ?int $familyId = null): ?CalendarEvent;

  public function getByUser(int $userId, ?int $limit = 50, ?int $offset = 0): array;

  public function getByFamily(int $familyId, ?int $limit = 50, ?int $offset = 0): array;

  public function getByDateRange(string $startDate, string $endDate, ?int $userId = null): array;

  public function filter(CalendarEventFilterDto $filterDto): array;

  public function findRecurringEvents(string $afterDate): array;

  public function count(CalendarEventFilterDto $filterDto): int;
}
