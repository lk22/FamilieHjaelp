<?php

namespace Tests\Feature\Profile\Calendar;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateAndDeleteCalendarEventTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Family $family;
    private Category $category;
    private CalendarEvent $event;

    protected function setUp(): void
    {
        parent::setUp();
        $this->family = Family::factory()->create();
        $this->user = User::factory()->create(['family_id' => $this->family->id]);
        $this->category = Category::factory()->create(['name' => 'Work']);
        $this->event = CalendarEvent::factory()->create([
            'user_id' => $this->user->id,
            'family_id' => $this->family->id,
            'category_id' => $this->category->id,
        ]);
    }

    public function test_user_can_update_calendar_event(): void
    {
        $updateData = [
            'title' => 'Updated Meeting',
            'location' => 'New Location',
            'color_code' => '#00FF00',
        ];

        $response = $this->actingAs($this->user)->patchJson(
            route('profile.calendar.update', $this->event->slug),
            $updateData
        );

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'event'])
            ->assertJsonPath('event.slug', 'updated-meeting');

        $this->assertDatabaseHas('calendar_events', [
            'id' => $this->event->id,
            'title' => 'Updated Meeting',
            'slug' => 'updated-meeting',
            'location' => 'New Location',
            'color_code' => '#00FF00',
        ]);
    }

    public function test_update_non_existent_event_returns_404(): void
    {
        $response = $this->actingAs($this->user)->patchJson(
            route('profile.calendar.update', 99999),
            ['title' => 'Updated']
        );

        $response->assertStatus(404);
    }

    public function test_user_can_delete_calendar_event(): void
    {
        $response = $this->actingAs($this->user)->deleteJson(
            route('profile.calendar.destroy', $this->event->slug)
        );

        $response->assertStatus(200)
            ->assertJson(['message' => 'Event deleted successfully']);

        $this->assertDatabaseMissing('calendar_events', [
            'id' => $this->event->id,
        ]);
    }

    public function test_delete_non_existent_event_returns_404(): void
    {
        $response = $this->actingAs($this->user)->deleteJson(
            route('profile.calendar.destroy', 99999)
        );

        $response->assertStatus(404);
    }

    public function test_user_can_archive_calendar_event(): void
    {
        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.archive', $this->event->slug)
        );

        $response->assertStatus(200)
            ->assertJson(['message' => 'Event archived successfully']);

        $this->assertDatabaseHas('calendar_events', [
            'id' => $this->event->id,
            'is_archived' => true,
        ]);
    }

    public function test_archive_non_existent_event_returns_404(): void
    {
        $response = $this->actingAs($this->user)->postJson(
            route('profile.calendar.archive', 99999)
        );

        $response->assertStatus(404);
    }

    public function test_events_from_other_families_cannot_be_accessed_or_modified(): void
    {
        $otherEvent = CalendarEvent::factory()->create(['family_id' => Family::factory()->create()->id]);

        $this->actingAs($this->user)->get(route('profile.calendar.show', $otherEvent->slug))->assertNotFound();
        $this->actingAs($this->user)->patchJson(route('profile.calendar.update', $otherEvent->slug), [
            'title' => 'Changed',
        ])->assertNotFound();
        $this->actingAs($this->user)->deleteJson(route('profile.calendar.destroy', $otherEvent->slug))->assertNotFound();
        $this->actingAs($this->user)->postJson(route('profile.calendar.archive', $otherEvent->slug))->assertNotFound();

        $this->assertDatabaseHas('calendar_events', [
            'id' => $otherEvent->id,
            'title' => $otherEvent->title,
            'is_archived' => false,
        ]);
    }

    public function test_delete_resolves_duplicate_slugs_within_the_users_family(): void
    {
        $otherEvent = CalendarEvent::factory()->create([
            'family_id' => Family::factory()->create()->id,
            'slug' => $this->event->slug,
            'start_datetime' => now()->subDay(),
        ]);

        $this->actingAs($this->user)
            ->deleteJson(route('profile.calendar.destroy', $this->event->slug))
            ->assertOk();

        $this->assertDatabaseMissing('calendar_events', ['id' => $this->event->id]);
        $this->assertDatabaseHas('calendar_events', ['id' => $otherEvent->id]);
    }

    public function test_update_validates_start_datetime(): void
    {
        $response = $this->actingAs($this->user)->patchJson(
            route('profile.calendar.update', $this->event->slug),
            ['start_datetime' => 'invalid-date']
        );

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['start_datetime']);
    }

    public function test_update_can_toggle_all_day(): void
    {
        $response = $this->actingAs($this->user)->patchJson(
            route('profile.calendar.update', $this->event->slug),
            ['is_all_day' => true]
        );

        $response->assertStatus(200);
        $this->assertDatabaseHas('calendar_events', [
            'id' => $this->event->id,
            'is_all_day' => true,
        ]);
    }

    public function test_archived_events_excluded_from_index(): void
    {
        $this->event->update(['is_archived' => true]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertViewHas('events', function ($events) {
            return !collect($events)->pluck('id')->contains($this->event->id);
        });
    }
}
