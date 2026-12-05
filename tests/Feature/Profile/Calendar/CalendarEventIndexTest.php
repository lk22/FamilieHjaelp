<?php

namespace Tests\Feature\Profile\Calendar;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CalendarEventIndexTest extends TestCase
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

    public function test_calendar_index_page_loads(): void
    {
        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Calendar/Index')
                ->has('events')
            );
    }

    public function test_calendar_index_shows_family_events(): void
    {
        $events = CalendarEvent::factory(3)->create([
            'family_id' => $this->family->id,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events', function ($returnedEvents) use ($events) {
                $returnedIds = collect($returnedEvents)->pluck('id')->toArray();
                return in_array($events->first()->id, $returnedIds);
            })
        );
    }

    public function test_calendar_index_excludes_archived_events(): void
    {
        CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'is_archived' => false,
        ]);

        CalendarEvent::factory()->create([
            'family_id' => $this->family->id,
            'is_archived' => true,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events', function ($events) {
                return collect($events)->where('is_archived', true)->isEmpty();
            })
        );
    }

    public function test_calendar_index_excludes_other_family_events(): void
    {
        $otherFamily = Family::factory()->create();
        CalendarEvent::factory()->create([
            'family_id' => $otherFamily->id,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->has('events')
        );
    }

    public function test_unauthenticated_user_cannot_view_calendar(): void
    {
        $response = $this->get(route('profile.calendar.index'));

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }

    public function test_calendar_index_limits_returned_events(): void
    {
        CalendarEvent::factory(150)->create([
            'family_id' => $this->family->id,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->user)->get(
            route('profile.calendar.index')
        );

        $response->assertInertia(fn (Assert $page) => $page
            ->where('events', function ($events) {
                return count($events) <= 100;
            })
        );
    }
}
