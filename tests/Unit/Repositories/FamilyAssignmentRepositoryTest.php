<?php

namespace Tests\Unit\Repositories;

use App\Contracts\FamilyAssignmentRepositoryContract;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\FamilyAssignment;
use App\Models\User;
use App\Repositories\FamilyAssignmentRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyAssignmentRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private FamilyAssignmentRepository $repository;

    private Family $family;

    private User $owner;

    private User $assignee;

    private CalendarEvent $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = app(FamilyAssignmentRepository::class);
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

    public function test_repository_implements_contract(): void
    {
        $this->assertInstanceOf(FamilyAssignmentRepositoryContract::class, $this->repository);
    }

    public function test_repository_stores_updates_and_deletes_family_assignment(): void
    {
        $assignment = $this->repository->store($this->attributes());

        $this->assertDatabaseHas('family_assignments', [
            'id' => $assignment->id,
            'family_id' => $this->family->id,
            'title' => 'Prepare dinner',
        ]);

        $this->assertTrue($this->repository->update($assignment, ['title' => 'Cook dinner']));
        $this->assertSame('Cook dinner', $assignment->fresh()->title);

        $this->assertTrue($this->repository->delete($assignment));
        $this->assertDatabaseMissing('family_assignments', ['id' => $assignment->id]);
    }

    public function test_repository_lists_only_family_assignments_and_eager_loads_relations(): void
    {
        $assignment = $this->repository->store($this->attributes());
        FamilyAssignment::factory()->create();
        $archived = $this->repository->store([...$this->attributes(), 'is_archived' => true]);

        $activeAssignments = $this->repository->getByFamily($this->family->id);
        $allAssignments = $this->repository->getByFamily($this->family->id, includeArchived: true);

        $this->assertCount(1, $activeAssignments);
        $this->assertSame($assignment->id, $activeAssignments[0]->id);
        $this->assertTrue($activeAssignments[0]->relationLoaded('calendarEvent'));
        $this->assertTrue($activeAssignments[0]->relationLoaded('assignedMember'));
        $this->assertCount(2, $allAssignments);
        $this->assertContains($archived->id, array_column($allAssignments, 'id'));
    }

    public function test_repository_returns_only_events_and_members_for_family(): void
    {
        $this->assertSame(
            [$this->event->id],
            array_column($this->repository->getCalendarEventsForFamily($this->family->id), 'id'),
        );
        $this->assertEqualsCanonicalizing(
            [$this->owner->id, $this->assignee->id],
            array_column($this->repository->getMembersForFamily($this->family->id), 'id'),
        );
    }

    public function test_repository_finds_assignment_only_in_its_family(): void
    {
        $assignment = $this->repository->store($this->attributes());

        $this->assertSame($assignment->id, $this->repository->findForFamily($assignment->id, $this->family->id)?->id);
        $this->assertNull($this->repository->findForFamily($assignment->id, $this->family->id + 100));
    }

    public function test_repository_toggles_completion_and_archive_timestamps(): void
    {
        $assignment = $this->repository->store($this->attributes());

        $this->assertTrue($this->repository->toggleCompleted($assignment));
        $this->assertTrue($assignment->fresh()->is_completed);
        $this->assertNotNull($assignment->fresh()->completed_at);
        $this->assertTrue($this->repository->toggleCompleted($assignment->fresh()));
        $this->assertFalse($assignment->fresh()->is_completed);
        $this->assertNull($assignment->fresh()->completed_at);

        $this->assertTrue($this->repository->toggleArchived($assignment->fresh()));
        $this->assertTrue($assignment->fresh()->is_archived);
        $this->assertNotNull($assignment->fresh()->archived_at);
        $this->assertTrue($this->repository->toggleArchived($assignment->fresh()));
        $this->assertFalse($assignment->fresh()->is_archived);
        $this->assertNull($assignment->fresh()->archived_at);
    }

    private function attributes(): array
    {
        return [
            'locale' => 'da',
            'user_id' => $this->owner->id,
            'family_id' => $this->family->id,
            'calendar_event_id' => $this->event->id,
            'assigned_member_id' => $this->assignee->id,
            'title' => 'Prepare dinner',
            'description' => 'Pick up groceries and cook.',
            'is_important' => true,
        ];
    }
}
