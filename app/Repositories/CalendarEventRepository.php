<?php

namespace App\Repositories;

use App\Contracts\CalendarEventRepositoryContract;
use App\Dto\CreateCalendarEventDto;
use App\Dto\UpdateCalendarEventDto;
use App\Dto\CalendarEventFilterDto;
use App\Models\CalendarEvent;
use Carbon\Carbon;

use Illuminate\Support\Str;

class CalendarEventRepository implements CalendarEventRepositoryContract
{
  public function store(CreateCalendarEventDto $dto): ?CalendarEvent
  {
    try {
      $event = CalendarEvent::create([
        'user_id' => $dto->user_id,
        'family_id' => $dto->family_id,
        'tagged_family_member_id' => $dto->tagged_family_member_id,
        'title' => $dto->title,
        'slug' => Str::slug($dto->title),
        'start_datetime' => $dto->start_datetime ? Carbon::parse($dto->start_datetime) : null,
        'end_datetime' => $dto->end_datetime ? Carbon::parse($dto->end_datetime) : null,
        'is_all_day' => $dto->is_all_day,
        'category_id' => $dto->category_id,
        'color_code' => $dto->color_code,
        'location' => $dto->location,
        'has_reminder' => $dto->has_reminder,
        'reminder_minutes_before' => $dto->reminder_minutes_before,
        'is_recurring' => $dto->is_recurring,
        'recurrence_pattern' => $dto->recurrence_pattern,
        'is_archived' => false,
        'assigned_note_id' => $dto->assigned_note_id,
      ]);

      return $event;
    } catch (\Exception $e) {
      report($e);
      return null;
    }
  }

  public function find(int $eventId): ?CalendarEvent
  {
    if ($eventId <= 0) {
      return null;
    }
    return CalendarEvent::find($eventId);
  }

  public function update(UpdateCalendarEventDto $dto): bool
  {
    try {
      $event = CalendarEvent::find($dto->id);

      if (!$event) {
        return false;
      }

      $updateData = [];

      if ($dto->title !== null) {
        $updateData['title'] = $dto->title;
        $updateData['slug'] = Str::slug($dto->title);
      }
      if ($dto->start_datetime !== null) {
        $updateData['start_datetime'] = Carbon::parse($dto->start_datetime);
      }
      if ($dto->end_datetime !== null) {
        $updateData['end_datetime'] = Carbon::parse($dto->end_datetime);
      }
      if ($dto->is_all_day !== null) {
        $updateData['is_all_day'] = $dto->is_all_day;
      }
      if ($dto->category_id !== null) {
        $updateData['category_id'] = $dto->category_id;
      }
      if ($dto->color_code !== null) {
        $updateData['color_code'] = $dto->color_code;
      }
      if ($dto->location !== null) {
        $updateData['location'] = $dto->location;
      }
      if ($dto->has_reminder !== null) {
        $updateData['has_reminder'] = $dto->has_reminder;
      }
      if ($dto->reminder_minutes_before !== null) {
        $updateData['reminder_minutes_before'] = $dto->reminder_minutes_before;
      }
      if ($dto->is_recurring !== null) {
        $updateData['is_recurring'] = $dto->is_recurring;
      }
      if ($dto->recurrence_pattern !== null) {
        $updateData['recurrence_pattern'] = $dto->recurrence_pattern;
      }
      if ($dto->is_archived !== null) {
        $updateData['is_archived'] = $dto->is_archived;
      }
      if ($dto->assigned_note_id !== null) {
        $updateData['assigned_note_id'] = $dto->assigned_note_id;
      }

      if (empty($updateData)) {
        return true;
      }

      return $event->update($updateData);
    } catch (\Exception $e) {
      report($e);
      return false;
    }
  }

  public function delete(CalendarEvent $event): bool
  {
    try {
      if (!$event) {
        return false;
      }

      return $event->delete();
    } catch (\Exception $e) {
      report($e);
      return false;
    }
  }

  public function archive(CalendarEvent $event): bool
  {
    try {
      if (!$event) {
        return false;
      }

      return $event->update(['is_archived' => true]);
    } catch (\Exception $e) {
      report($e);
      return false;
    }
  }

  public function getByUser(int $userId, ?int $limit = 50, ?int $offset = 0): array
  {
    return CalendarEvent::where('user_id', $userId)
      ->where('is_archived', false)
      ->orderBy('start_datetime', 'asc')
      ->limit($limit)
      ->offset($offset)
      ->get()
      ->all();
  }

  public function getBySlug(string $slug, ?int $limit = 50, ?int $offset = 0, $isArchived = false, ?int $familyId = null): ?CalendarEvent
  {
    $query = CalendarEvent::where('slug', $slug)->where('is_archived', $isArchived);

    if ($familyId !== null) {
      $query->where('family_id', $familyId);
    }

    return $query
      ->orderBy('start_datetime', 'asc')
      ->limit($limit)
      ->offset($offset)
      ->first();
  }

  public function getByFamily(int $familyId, ?int $limit = 50, ?int $offset = 0): array
  {
    return CalendarEvent::where('family_id', $familyId)
      ->where('is_archived', false)
      ->orderBy('start_datetime', 'asc')
      ->limit($limit)
      ->offset($offset)
      ->get()
      ->all();
  }

  public function getByDateRange(string $startDate, string $endDate, ?int $userId = null): array
  {
    $query = CalendarEvent::query()
      ->where('is_archived', false)
      ->whereBetween('start_datetime', [
        Carbon::parse($startDate),
        Carbon::parse($endDate),
      ]);

    if ($userId !== null) {
      $query->where('user_id', $userId);
    }

    return $query->orderBy('start_datetime', 'asc')
      ->get()
      ->all();
  }

  public function filter(CalendarEventFilterDto $filterDto): array
  {
    $query = CalendarEvent::query();

    if ($filterDto->user_id !== null) {
      $query->where('user_id', $filterDto->user_id);
    }

    if ($filterDto->family_id !== null) {
      $query->where('family_id', $filterDto->family_id);
    }

    if ($filterDto->category_id !== null) {
      $query->where('category_id', $filterDto->category_id);
    }

    if ($filterDto->is_archived !== null) {
      $query->where('is_archived', $filterDto->is_archived);
    }

    if ($filterDto->is_all_day !== null) {
      $query->where('is_all_day', $filterDto->is_all_day);
    }

    if ($filterDto->tagged_family_member_id !== null) {
      $query->where('tagged_family_member_id', $filterDto->tagged_family_member_id);
    }

    if ($filterDto->start_date !== null && $filterDto->end_date !== null) {
      $query->whereBetween('start_datetime', [
        Carbon::parse($filterDto->start_date),
        Carbon::parse($filterDto->end_date),
      ]);
    }

    return $query->orderBy('start_datetime', 'asc')
      ->limit($filterDto->limit)
      ->offset($filterDto->offset)
      ->get()
      ->all();
  }

  public function findRecurringEvents(string $afterDate): array
  {
    return CalendarEvent::where('is_recurring', true)
      ->where('is_archived', false)
      ->where('start_datetime', '>=', Carbon::parse($afterDate))
      ->get()
      ->all();
  }

  public function count(CalendarEventFilterDto $filterDto): int
  {
    $query = CalendarEvent::query();

    if ($filterDto->user_id !== null) {
      $query->where('user_id', $filterDto->user_id);
    }

    if ($filterDto->family_id !== null) {
      $query->where('family_id', $filterDto->family_id);
    }

    if ($filterDto->category_id !== null) {
      $query->where('category_id', $filterDto->category_id);
    }

    if ($filterDto->is_archived !== null) {
      $query->where('is_archived', $filterDto->is_archived);
    }

    if ($filterDto->start_date !== null && $filterDto->end_date !== null) {
      $query->whereBetween('start_datetime', [
        Carbon::parse($filterDto->start_date),
        Carbon::parse($filterDto->end_date),
      ]);
    }

    return $query->count();
  }
}
