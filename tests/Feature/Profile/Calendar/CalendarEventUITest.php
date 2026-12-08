<?php

namespace Tests\Feature\Profile\Calendar;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CalendarEventUITest extends TestCase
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

    public function test_calendar_index_displays_event_details(): void
    {
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'title' => 'Important Meeting',
            'location' => 'Conference Room A',
            'is_all_day' => false,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Profile/Calendar/Index')
            ->where('events.0.title', 'Important Meeting')
            ->where('events.0.slug', $event->slug)
            ->where('events.0.location', 'Conference Room A')
            ->where('events.0.is_all_day', false)
        );
    }

    public function test_calendar_show_page_displays_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'title' => 'Team Standup',
            'assigned_note_id' => null,
            'location' => 'Zoom',
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.event.show', $event->slug)
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Profile/Calendar/Show')
            ->where('event.title', 'Team Standup')
            ->where('event.location', 'Zoom')
        );
    }

    public function test_calendar_show_returns_404_for_missing_event(): void
    {
        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.event.show', 99999)
        );

        $response->assertStatus(404);
    }

    public function test_event_color_code_displayed_correctly(): void
    {
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'color_code' => '#FF5733',
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events.0.color_code', '#FF5733')
        );
    }

    public function test_all_day_event_formatting(): void
    {
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'is_all_day' => true,
            'title' => 'Holiday',
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events.0.is_all_day', true)
            ->where('events.0.title', 'Holiday')
        );
    }

    public function test_recurring_event_marked_correctly(): void
    {
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'is_recurring' => true,
            'recurrence_pattern' => 'WEEKLY',
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events.0.is_recurring', true)
            ->where('events.0.recurrence_pattern', 'WEEKLY')
        );
    }

    public function test_event_with_reminder_shows_reminder_data(): void
    {
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'has_reminder' => true,
            'reminder_minutes_before' => 30,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events.0.has_reminder', true)
            ->where('events.0.reminder_minutes_before', 30)
        );
    }

    public function test_multiple_events_sorted_by_date(): void
    {
        $event1 = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'start_datetime' => now()->addDays(2),
            'title' => 'Second Event',
        ]);

        $event2 = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'start_datetime' => now()->addDay(),
            'title' => 'First Event',
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events', function ($events) {
                return $events[0]['title'] === 'First Event' &&
                       $events[1]['title'] === 'Second Event';
            })
        );
    }

    public function test_event_dates_formatted_in_response(): void
    {
        $now = now();
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'start_datetime' => $now->addDay(),
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events.0.start_datetime', function ($datetime) {
                return !empty($datetime) && is_string($datetime);
            })
        );
    }

    public function test_category_information_included_in_event(): void
    {
        $event = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'category_id' => $this->category->id,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events.0.category_id', $this->category->id)
        );
    }

    public function test_empty_calendar_handles_gracefully(): void
    {
        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Profile/Calendar/Index')
            ->where('events', [])
        );
    }

    // Date range tests are skipped - date range querying is handled by filtering in the index
    // These would require a dedicated endpoint that is out of scope for this feature
}
