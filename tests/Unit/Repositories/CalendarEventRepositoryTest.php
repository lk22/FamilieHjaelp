<?php

namespace Tests\Unit\Repositories;

use App\Contracts\CalendarEventRepositoryContract;
use App\Dto\CreateCalendarEventDto;
use App\Dto\UpdateCalendarEventDto;
use App\Dto\CalendarEventFilterDto;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\User;
use App\Repositories\CalendarEventRepository;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarEventRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private CalendarEventRepository $repository;
    private User $user;
    private Family $family;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = app(CalendarEventRepository::class);
        $this->family = Family::factory()->create();
        $this->user = User::factory()->create(['family_id' => $this->family->id]);
        $this->category = Category::factory()->create(['name' => 'Work']);
    }

    public function test_repository_implements_contract(): void
    {
        $this->assertInstanceOf(CalendarEventRepositoryContract::class, $this->repository);
    }

    public function test_repository_can_store_event(): void
    {
        $dto = new CreateCalendarEventDto(
            title: 'Test Event',
            start_datetime: now()->addDay()->toIso8601String(),
            end_datetime: now()->addDay()->addHour()->toIso8601String(),
            user_id: $this->user->id,
            family_id: $this->family->id,
            category_id: $this->category->id,
            is_all_day: false,
            has_reminder: true,
            reminder_minutes_before: 15,
            is_recurring: false,
            recurrence_pattern: null,
            color_code: '#FF5733',
            location: 'Test Location',
            tagged_family_member_id: null,
            assigned_note_id: null,
        );

        $event = $this->repository->store($dto);

        $this->assertNotNull($event);
        $this->assertInstanceOf(CalendarEvent::class, $event);
        $this->assertEquals('Test Event', $event->title);
        $this->assertEquals($this->user->id, $event->user_id);
    }

    public function test_repository_returns_null_on_store_failure(): void
    {
        $dto = new CreateCalendarEventDto(
            title: 'Event',
            start_datetime: now()->toIso8601String(),
            end_datetime: null,
            user_id: 99999,
            family_id: 99999,
            category_id: null,
            is_all_day: false,
            has_reminder: false,
            reminder_minutes_before: null,
            is_recurring: false,
            recurrence_pattern: null,
            color_code: null,
            location: 'Test',
            tagged_family_member_id: null,
            assigned_note_id: null,
        );

        $event = $this->repository->store($dto);

        $this->assertNull($event);
    }

    public function test_repository_can_find_event(): void
    {
        $event = CalendarEvent::factory()->create();

        $found = $this->repository->find($event->id);

        $this->assertNotNull($found);
        $this->assertEquals($event->id, $found->id);
    }

    public function test_repository_returns_null_finding_non_existent_event(): void
    {
        $found = $this->repository->find(99999);

        $this->assertNull($found);
    }

    public function test_repository_returns_null_finding_invalid_id(): void
    {
        $found = $this->repository->find(-1);

        $this->assertNull($found);
    }

    public function test_repository_can_update_event(): void
    {
        $event = CalendarEvent::factory()->create();

        $dto = new UpdateCalendarEventDto(
            id: $event->id,
            title: 'Updated Title',
            start_datetime: null,
            end_datetime: null,
            is_all_day: null,
            category_id: null,
            color_code: '#00FF00',
            location: 'Updated Location',
            has_reminder: null,
            reminder_minutes_before: null,
            is_recurring: null,
            recurrence_pattern: null,
            assigned_note_id: null,
        );

        $success = $this->repository->update($dto);

        $this->assertTrue($success);
        $this->assertDatabaseHas('calendar_events', [
            'id' => $event->id,
            'title' => 'Updated Title',
            'location' => 'Updated Location',
        ]);
    }

    public function test_repository_returns_false_updating_non_existent_event(): void
    {
        $dto = new UpdateCalendarEventDto(
            id: 99999,
            title: 'Updated',
            start_datetime: null,
            end_datetime: null,
            is_all_day: null,
            category_id: null,
            color_code: null,
            location: null,
            has_reminder: null,
            reminder_minutes_before: null,
            is_recurring: null,
            recurrence_pattern: null,
            assigned_note_id: null,
        );

        $success = $this->repository->update($dto);

        $this->assertFalse($success);
    }

    public function test_repository_can_delete_event(): void
    {
        $event = CalendarEvent::factory()->create();

        $success = $this->repository->delete($event->id);

        $this->assertTrue($success);
        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
    }

    public function test_repository_returns_false_deleting_non_existent_event(): void
    {
        $success = $this->repository->delete(99999);

        $this->assertFalse($success);
    }

    public function test_repository_can_archive_event(): void
    {
        $event = CalendarEvent::factory()->create(['is_archived' => false]);

        $success = $this->repository->archive($event->id);

        $this->assertTrue($success);
        $this->assertDatabaseHas('calendar_events', [
            'id' => $event->id,
            'is_archived' => true,
        ]);
    }

    public function test_repository_can_get_by_user(): void
    {
        CalendarEvent::factory(5)->create(['user_id' => $this->user->id]);

        $events = $this->repository->getByUser($this->user->id, 10);

        $this->assertCount(5, $events);
        $this->assertContainsOnlyInstancesOf(CalendarEvent::class, $events);
    }

    public function test_repository_excludes_archived_events_from_get_by_user(): void
    {
        CalendarEvent::factory(3)->create([
            'user_id' => $this->user->id,
            'is_archived' => false,
        ]);
        CalendarEvent::factory(2)->create([
            'user_id' => $this->user->id,
            'is_archived' => true,
        ]);

        $events = $this->repository->getByUser($this->user->id, 10);

        $this->assertCount(3, $events);
    }

    public function test_repository_respects_limit_on_get_by_user(): void
    {
        CalendarEvent::factory(15)->create(['user_id' => $this->user->id]);

        $events = $this->repository->getByUser($this->user->id, 5);

        $this->assertCount(5, $events);
    }

    public function test_repository_can_get_by_family(): void
    {
        CalendarEvent::factory(4)->create(['family_id' => $this->family->id]);

        $events = $this->repository->getByFamily($this->family->id, 10);

        $this->assertCount(4, $events);
    }

    public function test_repository_can_get_by_date_range(): void
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        CalendarEvent::factory(3)->create([
            'start_datetime' => $startDate->addDays(5),
        ]);

        $events = $this->repository->getByDateRange(
            $startDate->toDateTimeString(),
            $endDate->toDateTimeString()
        );

        $this->assertCount(3, $events);
    }

    public function test_repository_excludes_archived_in_date_range(): void
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        $eventDate = $startDate->clone()->addDays(5);

        CalendarEvent::factory(2)->create([
            'start_datetime' => $eventDate,
            'is_archived' => false,
        ]);
        CalendarEvent::factory(1)->create([
            'start_datetime' => $eventDate,
            'is_archived' => true,
        ]);

        $events = $this->repository->getByDateRange(
            $startDate->toDateTimeString(),
            $endDate->toDateTimeString()
        );

        $this->assertCount(2, $events);
    }

    public function test_repository_can_filter_events(): void
    {
        CalendarEvent::factory(3)->create(['user_id' => $this->user->id]);

        $filter = new CalendarEventFilterDto(
            user_id: $this->user->id,
            limit: 10,
        );

        $events = $this->repository->filter($filter);

        $this->assertCount(3, $events);
    }

    public function test_repository_can_find_recurring_events(): void
    {
        CalendarEvent::factory(2)->create(['is_recurring' => true]);
        CalendarEvent::factory(1)->create(['is_recurring' => false]);

        $events = $this->repository->findRecurringEvents(now()->toDateTimeString());

        $this->assertGreaterThanOrEqual(2, count($events));
    }

    public function test_repository_can_count_filtered_events(): void
    {
        CalendarEvent::factory(5)->create(['user_id' => $this->user->id]);

        $filter = new CalendarEventFilterDto(
            user_id: $this->user->id,
            limit: 10,
        );

        $count = $this->repository->count($filter);

        $this->assertEquals(5, $count);
    }
}
