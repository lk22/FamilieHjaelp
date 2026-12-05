<?php

namespace App\Dto;

class CalendarEventFilterDto
{
  public function __construct(
    public ?int $user_id = null,
    public ?int $family_id = null,
    public ?int $category_id = null,
    public ?string $start_date = null,
    public ?string $end_date = null,
    public ?bool $is_archived = null,
    public ?bool $is_all_day = null,
    public ?int $tagged_family_member_id = null,
    public ?int $limit = 50,
    public ?int $offset = 0,
  ) {}
}
