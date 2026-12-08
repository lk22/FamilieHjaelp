<?php

namespace Tests\Unit\Services;

use App\Contracts\CalendarEventServiceContract;
use App\Dto\CreateCalendarEventDto;
use App\Dto\UpdateCalendarEventDto;
use App\Dto\CalendarEventFilterDto;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\User;
use App\Services\CalendarEventService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarEventServiceTest extends TestCase
{
    use RefreshDatabase;

    private CalendarEventService $service;
    private User $user;
    private Family $family;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(CalendarEventService::class);
        $this->family = Family::factory()->create();
        $this->user = User::factory()->create(['family_id' => $this->family->id]);
        $this->category = Category::factory()->create(['name' => 'Work']);
    }

    public function test_service_implements_contract(): void
    {
        $this->assertInstanceOf(CalendarEventServiceContract::class, $this->service);
    }

    public function test_service_can_create_event(): void
    {
        $dto = new CreateCalendarEventDto(
            title: 'Team Meeting',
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
            location: 'Conference Room',
            tagged_family_member_id: null,
            assigned_note_id: null,
        );

        $response = $this->service->createEvent($dto);

        $this->assertNotNull($response);
        $this->assertEquals('Team Meeting', $response->title);
        $this->assertEquals($this->user->id, $response->user_id);
    }

    public function test_service_returns_null_on_creation_failure(): void
    {
        $dto = new CreateCalendarEventDto(
            title: 'Event',
            start_datetime: now()->toIso8601String(),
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
            end_datetime: null,
        );

        $response = $this->service->createEvent($dto);

        $this->assertNull($response);
    }

    public function test_service_can_update_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'user_id' => $this->user->id,
            'family_id' => $this->family->id,
        ]);

        $dto = new UpdateCalendarEventDto(
            id: $event->id,
            title: 'Updated Title',
            start_datetime: null,
            end_datetime: null,
            is_all_day: null,
            category_id: null,
            color_code: '#00FF00',
            location: 'New Location',
            has_reminder: null,
            reminder_minutes_before: null,
            is_recurring: null,
            recurrence_pattern: null,
            assigned_note_id: null,
        );

        $response = $this->service->updateEvent($dto);

        $this->assertNotNull($response);
        $this->assertEquals('Updated Title', $response->title);
        $this->assertEquals('New Location', $response->location);
    }

    public function test_service_returns_null_on_update_non_existent_event(): void
    {
        $dto = new UpdateCalendarEventDto(
            id: 99999,
            title: 'Updated Title',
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

        $response = $this->service->updateEvent($dto);

        $this->assertNull($response);
    }

    public function test_service_can_delete_event(): void
    {
        $event = CalendarEvent::factory()->create();

        $success = $this->service->deleteEvent($event->slug);

        $this->assertTrue($success);
        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
    }

    public function test_service_returns_false_deleting_non_existent_event(): void
    {
        $success = $this->service->deleteEvent('non-existent-event');

        $this->assertFalse($success);
    }

    public function test_service_can_archive_event(): void
    {
        $event = CalendarEvent::factory()->create(['is_archived' => false]);

        $success = $this->service->archiveEvent($event->slug);

        $this->assertTrue($success);
        $this->assertTrue((bool)$event->fresh()->is_archived);
    }

    public function test_service_can_get_single_event(): void
    {
        $event = CalendarEvent::factory()->create();

        $response = $this->service->getEvent($event->slug);

        $this->assertNotNull($response);
        $this->assertEquals($event->id, $response->id);
    }

    public function test_service_returns_null_getting_non_existent_event(): void
    {
        $response = $this->service->getEvent('non-existent-event');

        $this->assertNull($response);
    }

    public function test_service_can_get_user_events(): void
    {
        CalendarEvent::factory(5)->create(['user_id' => $this->user->id]);

        $events = $this->service->getUserEvents($this->user->id, 10);

        $this->assertCount(5, $events);
    }

    public function test_service_respects_limit_on_user_events(): void
    {
        CalendarEvent::factory(15)->create(['user_id' => $this->user->id]);

        $events = $this->service->getUserEvents($this->user->id, 5);

        $this->assertCount(5, $events);
    }

    public function test_service_can_get_family_events(): void
    {
        CalendarEvent::factory(3)->create(['family_id' => $this->family->id]);

        $events = $this->service->getFamilyEvents($this->family->id, 10);

        $this->assertCount(3, $events);
    }

    public function test_service_can_filter_events(): void
    {
        CalendarEvent::factory(3)->create([
            'user_id' => $this->user->id,
            'is_archived' => false,
        ]);

        $filter = new CalendarEventFilterDto(
            user_id: $this->user->id,
            is_archived: false,
            limit: 10,
        );

        $events = $this->service->filterEvents($filter);

        $this->assertCount(3, $events);
    }

    public function test_service_can_get_events_by_date_range(): void
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        CalendarEvent::factory(3)->create([
            'start_datetime' => $startDate->addDays(5),
            'user_id' => $this->user->id,
        ]);

        $events = $this->service->getEventsByDateRange(
            $startDate->toDateTimeString(),
            $endDate->toDateTimeString(),
            $this->user->id
        );

        $this->assertCount(3, $events);
    }

    public function test_service_excludes_events_outside_date_range(): void
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->addDays(5);

        CalendarEvent::factory()->create([
            'start_datetime' => now()->addMonth(),
            'user_id' => $this->user->id,
        ]);

        $events = $this->service->getEventsByDateRange(
            $startDate->toDateTimeString(),
            $endDate->toDateTimeString(),
            $this->user->id
        );

        $this->assertCount(0, $events);
    }

    public function test_service_can_get_recurring_events(): void
    {
        CalendarEvent::factory(3)->create(['is_recurring' => true]);

        $events = $this->service->getRecurringEvents(now()->toDateTimeString());

        $this->assertGreaterThanOrEqual(3, count($events));
    }

    public function test_service_can_count_filtered_events(): void
    {
        CalendarEvent::factory(5)->create(['user_id' => $this->user->id]);

        $filter = new CalendarEventFilterDto(
            user_id: $this->user->id,
            limit: 10,
        );

        $count = $this->service->countEvents($filter);

        $this->assertEquals(5, $count);
    }
}
