<?php

namespace Tests\Unit\Services;

use App\Contracts\FamilyAssignmentServiceContract;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Family;
use App\Models\FamilyAssignment;
use App\Models\User;
use App\Services\FamilyAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FamilyAssignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    private FamilyAssignmentService $service;

    private Family $family;

    private User $owner;

    private User $assignee;

    private CalendarEvent $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(FamilyAssignmentService::class);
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

    public function test_service_implements_contract(): void
    {
        $this->assertInstanceOf(FamilyAssignmentServiceContract::class, $this->service);
    }

    public function test_service_creates_and_retrieves_assignments_for_a_family(): void
    {
        $assignment = $this->service->createAssignment($this->attributes());

        $this->assertInstanceOf(FamilyAssignment::class, $assignment);
        $this->assertSame($assignment->id, $this->service->getAssignment($assignment->id, $this->family->id)?->id);
        $this->assertNull($this->service->getAssignment($assignment->id, $this->family->id + 100));
        $this->assertCount(1, $this->service->getFamilyAssignments($this->family->id));
        $this->assertCount(1, $this->service->getCalendarEventsForFamily($this->family->id));
        $this->assertCount(2, $this->service->getMembersForFamily($this->family->id));
    }

    public function test_service_updates_status_and_deletes_assignment(): void
    {
        $assignment = $this->service->createAssignment($this->attributes());

        $this->assertTrue($this->service->updateAssignment($assignment, ['title' => 'Updated assignment']));
        $this->assertSame('Updated assignment', $assignment->fresh()->title);
        $this->assertTrue($this->service->toggleCompleted($assignment->fresh()));
        $this->assertTrue($assignment->fresh()->is_completed);
        $this->assertTrue($this->service->toggleArchived($assignment->fresh()));
        $this->assertTrue($assignment->fresh()->is_archived);
        $this->assertTrue($this->service->deleteAssignment($assignment->fresh()));
        $this->assertDatabaseMissing('family_assignments', ['id' => $assignment->id]);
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
