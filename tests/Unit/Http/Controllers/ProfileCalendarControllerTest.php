<?php

namespace Tests\Unit\Http\Controllers;

use App\Contracts\CalendarEventServiceContract;
use App\Dto\CreateCalendarEventDto;
use App\Dto\CalendarEventResponseDto;
use App\Http\Controllers\ProfileCalendarController;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class ProfileCalendarControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Family $family;
    private Category $category;
    private CalendarEventServiceContract $mockService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->family = Family::factory()->create();
        $this->user = User::factory()->create(['family_id' => $this->family->id]);
        $this->category = Category::factory()->create();
        $this->mockService = Mockery::mock(CalendarEventServiceContract::class);
    }

    public function test_index_returns_inertia_response(): void
    {
        $event = CalendarEvent::factory()->create(['family_id' => $this->family->id]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Profile/Calendar/Index')
            ->has('events')
        );
    }

    public function test_index_filters_by_family(): void
    {
        $userEvent = CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'is_archived' => false,
        ]);

        $otherFamily = Family::factory()->create();
        $otherEvent = CalendarEvent::factory()->create([
            'family_id' => $otherFamily->id,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn ($page) => $page
            ->has('events', 1)
            ->where('events.0.id', $userEvent->id)
        );
    }

    public function test_show_returns_single_event(): void
    {
        $event = CalendarEvent::factory()->create(['family_id' => $this->family->id]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.show', $event->slug)
        );

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Profile/Calendar/Show')
            ->has('event')
            ->where('event.id', $event->id)
        );
    }

    public function test_show_aborts_404_for_missing_event(): void
    {
        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.show', 99999)
        );

        $response->assertStatus(404);
    }

    public function test_store_creates_event_with_valid_data(): void
    {
        $eventData = [
            'title' => 'New Event',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'end_datetime' => now()->addDay()->addHour()->format('Y-m-d\TH:i'),
            'is_all_day' => false,
            'category_id' => $this->category->id,
            'color_code' => '#FF5733',
            'location' => 'Test Location',
            'has_reminder' => true,
            'reminder_minutes_before' => 15,
            'is_recurring' => false,
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'event']);
    }

    public function test_store_requires_authentication(): void
    {
        $eventData = [
            'title' => 'New Event',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'location' => 'Test',
        ];

        $response = $this->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(401);
    }

    public function test_store_validates_title(): void
    {
        $eventData = [
            'title' => '',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'location' => 'Test',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_store_validates_start_datetime(): void
    {
        $eventData = [
            'title' => 'Event',
            'start_datetime' => '',
            'location' => 'Test',
        ];

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['start_datetime']);
    }

    public function test_update_modifies_event(): void
    {
        $event = CalendarEvent::factory()->create(['family_id' => $this->family->id]);

        $updateData = [
            'title' => 'Updated Title',
            'location' => 'Updated Location',
        ];

        $response = $this->actingAs($this->user)->patchJson(
            route('profile.calendar.update', $event->slug),
            $updateData
        );

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'event']);
    }

    public function test_update_returns_404_for_missing_event(): void
    {
        $response = $this->actingAs($this->user)->patchJson(
            route('profile.calendar.update', 99999),
            ['title' => 'Updated']
        );

        $response->assertStatus(404);
    }

    public function test_update_validates_input(): void
    {
        $event = CalendarEvent::factory()->create();

        $response = $this->actingAs($this->user)->patchJson(
            route('profile.calendar.update', $event->slug),
            ['start_datetime' => 'invalid']
        );

        $response->assertStatus(422);
    }

    public function test_destroy_deletes_event(): void
    {
        $event = CalendarEvent::factory()->create(['family_id' => $this->family->id]);

        $response = $this->actingAs($this->user)->deleteJson(
            route('profile.calendar.destroy', $event->slug)
        );

        $response->assertStatus(200)
            ->assertJson(['message' => 'Event deleted successfully']);

        $this->assertDatabaseMissing('calendar_events', ['id' => $event->id]);
    }

    public function test_destroy_returns_404_for_missing_event(): void
    {
        $response = $this->actingAs($this->user)->deleteJson(
            route('profile.calendar.destroy', 99999)
        );

        $response->assertStatus(404);
    }

    public function test_archive_marks_event_archived(): void
    {
        $event = CalendarEvent::factory()->create(['family_id' => $this->family->id, 'is_archived' => false]);

        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.archive', $event->slug)
        );

        $response->assertStatus(200)
            ->assertJson(['message' => 'Event archived successfully']);

        $this->assertEquals(1, $event->fresh()->is_archived);
    }

    public function test_archive_returns_404_for_missing_event(): void
    {
        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.archive', 99999)
        );

        $response->assertStatus(404);
    }

    public function test_get_by_date_range_returns_events(): void
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        $eventDate = $startDate->clone()->addDays(5);

        CalendarEvent::factory(2)->create([
            'user_id' => $this->user->id,
            'start_datetime' => $eventDate,
        ]);

        $response = $this->actingAs($this->user)->getJson(
            route('profile.calendar.getByDateRange') . '?' . http_build_query([
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
            ])
        );

        $response->assertStatus(200)
            ->assertJsonStructure(['events', 'total'])
            ->assertJson(['total' => 2]);
    }

    public function test_get_by_date_range_validates_dates(): void
    {
        $response = $this->actingAs($this->user)->getJson(
            route('profile.calendar.getByDateRange') . '?' . http_build_query([
                'start_date' => 'invalid',
                'end_date' => 'invalid',
            ])
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['start_date', 'end_date']);
    }

    public function test_get_by_date_range_requires_end_after_start(): void
    {
        $response = $this->actingAs($this->user)->getJson(
            route('profile.calendar.getByDateRange') . '?' . http_build_query([
                'start_date' => now()->addDays(2)->format('Y-m-d'),
                'end_date' => now()->format('Y-m-d'),
            ])
        );

        $response->assertStatus(422);
    }

    public function test_controller_sets_user_id_from_authenticated_user(): void
    {
        $eventData = [
            'title' => 'Event',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'location' => 'Test',
            'category_id' => $this->category->id,
        ];

        $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $this->assertDatabaseHas('calendar_events', [
            'user_id' => $this->user->id,
            'title' => 'Event',
        ]);
    }

    public function test_controller_sets_family_id_from_authenticated_user(): void
    {
        $eventData = [
            'title' => 'Event',
            'start_datetime' => now()->addDay()->format('Y-m-d\TH:i'),
            'location' => 'Test',
            'category_id' => $this->category->id,
        ];

        $this->actingAs($this->user)->postJson(
            route('profile.calendar.store'),
            $eventData
        );

        $this->assertDatabaseHas('calendar_events', [
            'family_id' => $this->family->id,
            'title' => 'Event',
        ]);
    }
}
