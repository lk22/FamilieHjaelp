<?php

namespace Tests\Feature\Profile\Calendar;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateCalendarEventTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Family $family;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->family = Family::factory()->create();
        $this->user = User::factory()->create(['family_id' => $this->family->id]);
        $this->category = Category::factory()->create(['name' => 'Work']);
    }

    public function test_authenticated_user_can_create_calendar_event(): void
    {
        $eventData = [
            'title' => 'Team Meeting',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'end_datetime' => now()->addDay()->addHour()->format('Y-m-d\TH:i'),
            'is_all_day' => false,
            'category_id' => $this->category->id,
            'color_code' => '#FF5733',
            'location' => 'Conference Room A',
            'has_reminder' => true,
            'reminder_minutes_before' => 15,
            'is_recurring' => false,
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'event' => [
                    'id',
                    'title',
                    'slug',
                    'start_datetime',
                    'end_datetime',
                    'user_id',
                    'family_id',
                ]
            ])
            ->assertJsonPath('event.slug', 'team-meeting');

        $this->assertDatabaseHas('calendar_events', [
            'title' => 'Team Meeting',
            'slug' => 'team-meeting',
            'user_id' => $this->user->id,
            'family_id' => $this->family->id,
            'location' => 'Conference Room A',
        ]);
    }

    public function test_creating_all_day_event_ignores_time(): void
    {
        $eventData = [
            'title' => 'Holiday',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'is_all_day' => true,
            'category_id' => $this->category->id,
            'location' => 'Anywhere',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(201);
        $this->assertDatabaseHas('calendar_events', [
            'is_all_day' => true,
            'title' => 'Holiday',
        ]);
    }

    public function test_creating_recurring_event(): void
    {
        $eventData = [
            'title' => 'Weekly Standup',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'is_recurring' => true,
            'recurrence_pattern' => 'WEEKLY',
            'category_id' => $this->category->id,
            'location' => 'Zoom',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(201);
        $this->assertDatabaseHas('calendar_events', [
            'is_recurring' => true,
            'recurrence_pattern' => 'WEEKLY',
        ]);
    }

    public function test_event_requires_title(): void
    {
        $eventData = [
            'title' => '',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'location' => 'Test Location',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_event_requires_start_datetime(): void
    {
        $eventData = [
            'title' => 'Test Event',
            'start_datetime' => '',
            'location' => 'Test Location',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['start_datetime']);
    }

    public function test_end_datetime_must_be_after_start_datetime(): void
    {
        $eventData = [
            'title' => 'Invalid Event',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'end_datetime' => now()->format('Y-m-d\TH:i'),
            'location' => 'Test Location',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(422);
    }

    public function test_unauthenticated_user_cannot_create_event(): void
    {
        $eventData = [
            'title' => 'Team Meeting',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'location' => 'Test Location',
        ];

        $response = $this->postJson(route('profile.calendar.store'), $eventData);

        $response->assertStatus(401);
    }

    public function test_reminder_minutes_required_when_has_reminder_true(): void
    {
        $eventData = [
            'title' => 'Event with Reminder',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'has_reminder' => true,
            'reminder_minutes_before' => null,
            'location' => 'Test Location',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['reminder_minutes_before']);
    }

    public function test_category_id_must_exist(): void
    {
        $eventData = [
            'title' => 'Event',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'category_id' => 99999,
            'location' => 'Test Location',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['category_id']);
    }
}
