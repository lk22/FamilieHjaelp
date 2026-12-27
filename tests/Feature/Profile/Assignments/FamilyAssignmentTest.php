<?php

namespace Tests\Feature\Profile\Assignments;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\FamilyAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FamilyAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private Family $family;

    private User $owner;

    private User $assignee;

    private CalendarEvent $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->family = Family::factory()->create();
        $this->owner = User::factory()->create(['family_id' => $this->family->id]);
        $this->assignee = User::factory()->create(['family_id' => $this->family->id]);
        $category = Category::factory()->create();
        $this->event = CalendarEvent::factory()->create([
            'user_id' => $this->owner->id,
            'family_id' => $this->family->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_index_and_form_pages_render_family_scoped_data(): void
    {
        $assignment = FamilyAssignment::factory()->create($this->attributes());
        $otherFamily = Family::factory()->create();
        $otherUser = User::factory()->create(['family_id' => $otherFamily->id]);
        $otherEvent = CalendarEvent::factory()->create(['user_id' => $otherUser->id, 'family_id' => $otherFamily->id]);
        FamilyAssignment::factory()->create([
            'family_id' => $otherFamily->id,
            'user_id' => $otherUser->id,
            'calendar_event_id' => $otherEvent->id,
            'assigned_member_id' => $otherUser->id,
        ]);

        $this->actingAs($this->owner)
            ->get(route('profile.assignments.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Assignments/Index')
                ->has('assignments', 1)
                ->where('assignments.0.id', $assignment->id)
                ->where('assignments.0.assigned_member.name', $this->assignee->name)
                ->where('calendarEvents.0.id', $this->event->id)
                ->has('members', 2)
            );

        $this->actingAs($this->owner)
            ->get(route('profile.assignments.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Assignments/Create')
                ->where('calendarEvents.0.id', $this->event->id)
                ->has('members', 2)
            );
    }

    public function test_family_member_can_create_assignment_and_view_edit_pages(): void
    {
        $response = $this->actingAs($this->owner)->post(route('profile.assignments.store'), $this->payload());
        $response->assertSessionDoesntHaveErrors();

        $assignment = FamilyAssignment::query()->where('title', 'Prepare dinner')->firstOrFail();
        $response->assertRedirect(route('profile.assignments.show', $assignment));
        $this->assertSame($this->owner->id, $assignment->user_id);
        $this->assertSame($this->family->id, $assignment->family_id);
        $this->assertFalse($assignment->is_completed);

        $this->actingAs($this->owner)
            ->get(route('profile.assignments.show', $assignment))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Assignments/Show')
                ->where('assignment.id', $assignment->id)
                ->where('assignment.calendar_event.title', $this->event->title)
                ->where('calendarEvents.0.id', $this->event->id)
                ->has('members', 2)
            );

        $this->actingAs($this->owner)
            ->get(route('profile.assignments.edit', $assignment))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Profile/Assignments/Edit')
                ->where('assignment.id', $assignment->id)
                ->has('calendarEvents', 1)
            );
    }

    public function test_creation_validates_required_fields_and_family_membership(): void
    {
        $this->actingAs($this->owner)
            ->post(route('profile.assignments.store'), [])
            ->assertSessionHasErrors(['title', 'locale', 'calendar_event_id', 'assigned_member_id', 'is_important']);

        $otherFamily = Family::factory()->create();
        $otherUser = User::factory()->create(['family_id' => $otherFamily->id]);
        $otherEvent = CalendarEvent::factory()->create(['user_id' => $otherUser->id, 'family_id' => $otherFamily->id]);

        $this->actingAs($this->owner)
            ->post(route('profile.assignments.store'), [
                ...$this->payload(),
                'calendar_event_id' => $otherEvent->id,
                'assigned_member_id' => $otherUser->id,
            ])
            ->assertSessionHasErrors(['calendar_event_id', 'assigned_member_id']);

        $this->assertDatabaseCount('family_assignments', 0);
    }

    public function test_family_member_can_update_and_delete_an_assignment(): void
    {
        $assignment = FamilyAssignment::factory()->create($this->attributes());

        $this->actingAs($this->owner)
            ->put(route('profile.assignments.update', $assignment), [
                ...$this->payload(),
                'title' => 'Updated dinner plan',
                'is_important' => false,
            ])
            ->assertRedirect(route('profile.assignments.show', $assignment));

        $this->assertSame('Updated dinner plan', $assignment->fresh()->title);
        $this->assertFalse($assignment->fresh()->is_important);

        $this->actingAs($this->owner)
            ->delete(route('profile.assignments.destroy', $assignment))
            ->assertRedirect(route('profile.assignments.index'));
        $this->assertDatabaseMissing('family_assignments', ['id' => $assignment->id]);
    }

    public function test_update_request_rejects_references_from_another_family(): void
    {
        $assignment = FamilyAssignment::factory()->create($this->attributes());
        $otherFamily = Family::factory()->create();
        $otherUser = User::factory()->create(['family_id' => $otherFamily->id]);
        $otherEvent = CalendarEvent::factory()->create([
            'user_id' => $otherUser->id,
            'family_id' => $otherFamily->id,
        ]);

        $this->actingAs($this->owner)
            ->put(route('profile.assignments.update', $assignment), [
                ...$this->payload(),
                'calendar_event_id' => $otherEvent->id,
                'assigned_member_id' => $otherUser->id,
            ])
            ->assertSessionHasErrors(['calendar_event_id', 'assigned_member_id']);

        $this->assertSame('Prepare dinner', $assignment->fresh()->title);
    }

    public function test_assignment_status_actions_update_flags_and_timestamps(): void
    {
        $assignment = FamilyAssignment::factory()->create($this->attributes());

        $this->actingAs($this->owner)
            ->from(route('profile.assignments.show', $assignment))
            ->patch(route('profile.assignments.complete', $assignment))
            ->assertRedirect(route('profile.assignments.show', $assignment));
        $this->assertTrue($assignment->fresh()->is_completed);
        $this->assertNotNull($assignment->fresh()->completed_at);

        $this->actingAs($this->owner)->patch(route('profile.assignments.complete', $assignment));
        $this->assertFalse($assignment->fresh()->is_completed);
        $this->assertNull($assignment->fresh()->completed_at);

        $this->actingAs($this->owner)->patch(route('profile.assignments.archive', $assignment));
        $this->assertTrue($assignment->fresh()->is_archived);
        $this->assertNotNull($assignment->fresh()->archived_at);

        $this->actingAs($this->owner)->patch(route('profile.assignments.archive', $assignment));
        $this->assertFalse($assignment->fresh()->is_archived);
        $this->assertNull($assignment->fresh()->archived_at);
    }

    public function test_archiving_does_not_change_assignment_when_policy_denies_it(): void
    {
        $assignment = FamilyAssignment::factory()->create($this->attributes());
        Gate::before(fn (User $user, string $ability) => $ability === 'toggleArchived' ? false : null);

        $this->actingAs($this->owner)
            ->patch(route('profile.assignments.archive', $assignment))
            ->assertForbidden();

        $this->assertFalse($assignment->fresh()->is_archived);
        $this->assertNull($assignment->fresh()->archived_at);
    }

    public function test_assignment_policy_is_applied_to_the_family_assignment_model(): void
    {
        $assignment = FamilyAssignment::factory()->create($this->attributes());
        $otherUser = User::factory()->create();

        $this->assertTrue(Gate::forUser($this->owner)->allows('create', FamilyAssignment::class));
        $this->assertTrue(Gate::forUser($this->owner)->allows('view', $assignment));
        $this->assertFalse(Gate::forUser($otherUser)->allows('view', $assignment));
    }

    public function test_assignments_are_hidden_from_other_families_and_users_without_a_family(): void
    {
        $assignment = FamilyAssignment::factory()->create($this->attributes());
        $otherFamilyUser = User::factory()->create();
        $userWithoutFamily = User::factory()->create(['family_id' => null]);

        $this->actingAs($otherFamilyUser)
            ->get(route('profile.assignments.show', $assignment))
            ->assertNotFound();
        $this->actingAs($userWithoutFamily)
            ->get(route('profile.assignments.index'))
            ->assertForbidden();
    }

    public function test_assignment_routes_require_authentication(): void
    {
        $this->get(route('profile.assignments.index'))->assertRedirect(route('login'));
    }

    private function payload(): array
    {
        return [
            'title' => 'Prepare dinner',
            'description' => 'Pick up groceries and cook.',
            'locale' => 'da',
            'calendar_event_id' => $this->event->id,
            'assigned_member_id' => $this->assignee->id,
            'is_important' => true,
        ];
    }

    private function attributes(): array
    {
        return [
            ...$this->payload(),
            'user_id' => $this->owner->id,
            'family_id' => $this->family->id,
        ];
    }
}
