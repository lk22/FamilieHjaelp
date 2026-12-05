<?php

namespace App\Dto;

class UpdateCalendarEventDto
{
  public function __construct(
    public int $id,
    public ?string $title = null,
    public ?string $start_datetime = null,
    public ?string $end_datetime = null,
    public ?bool $is_all_day = null,
    public ?int $category_id = null,
    public ?string $color_code = null,
    public ?string $location = null,
    public ?bool $has_reminder = null,
    public ?int $reminder_minutes_before = null,
    public ?bool $is_recurring = null,
    public ?string $recurrence_pattern = null,
    public ?bool $is_archived = null,
    public ?int $assigned_note_id = null,
  ) {}
}
