<?php

namespace App\Dto;

class CalendarEventResponseDto
{
  public function __construct(
    public int $id,
    public string $title,
    public string $slug,
    public string $start_datetime,
    public ?string $end_datetime,
    public int $user_id,
    public ?int $family_id,
    public ?int $tagged_family_member_id,
    public bool $is_all_day,
    public ?int $category_id,
    public ?string $color_code,
    public ?string $location,
    public bool $has_reminder,
    public ?int $reminder_minutes_before,
    public bool $is_recurring,
    public ?string $recurrence_pattern,
    public bool $is_archived,
    public ?int $assigned_note_id,
    public string $created_at,
    public string $updated_at,
  ) {}

  public static function fromModel($model): self
  {
    return new self(
      id: $model->id,
      title: $model->title,
      slug: $model->slug,
      start_datetime: $model->start_datetime?->toIso8601String(),
      end_datetime: $model->end_datetime?->toIso8601String(),
      user_id: $model->user_id,
      family_id: $model->family_id,
      tagged_family_member_id: $model->tagged_family_member_id,
      is_all_day: $model->is_all_day,
      category_id: $model->category_id,
      color_code: $model->color_code,
      location: $model->location,
      has_reminder: $model->has_reminder,
      reminder_minutes_before: $model->reminder_minutes_before,
      is_recurring: $model->is_recurring,
      recurrence_pattern: $model->recurrence_pattern,
      is_archived: $model->is_archived,
      assigned_note_id: $model->assigned_note_id ?? null,
      created_at: $model->created_at->toIso8601String(),
      updated_at: $model->updated_at->toIso8601String(),
    );
  }

  public function toArray(): array
  {
    return [
      'id' => $this->id,
      'title' => $this->title,
      'slug' => $this->slug,
      'start_datetime' => $this->start_datetime,
      'end_datetime' => $this->end_datetime,
      'user_id' => $this->user_id,
      'family_id' => $this->family_id,
      'tagged_family_member_id' => $this->tagged_family_member_id,
      'is_all_day' => $this->is_all_day,
      'category_id' => $this->category_id,
      'color_code' => $this->color_code,
      'location' => $this->location,
      'has_reminder' => $this->has_reminder,
      'reminder_minutes_before' => $this->reminder_minutes_before,
      'is_recurring' => $this->is_recurring,
      'recurrence_pattern' => $this->recurrence_pattern,
      'is_archived' => $this->is_archived,
      'assigned_note_id' => $this->assigned_note_id,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
    ];
  }
}
