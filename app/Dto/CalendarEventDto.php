<?php

namespace App\Dto;

class CalendarEventDto
{
  public function __construct(
    public string $title,
    public string $slug,
    public \DateTime $start_datetime,
    public int $user_id,
    public ?\DateTime $end_datetime = null,
    public ?int $family_id = null,
    public ?int $tagged_family_member_id = null,
    public bool $is_all_day = false,
    public ?int $category_id = null,
    public ?string $color_code = null,
    public ?string $location = null,
    public bool $has_reminder = false,
    public ?int $reminder_minutes_before = null,
    public bool $is_recurring = false,
    public ?string $recurrence_pattern = null,
    public bool $is_archived = false,
    public ?string $description = null,
  ) {}
}