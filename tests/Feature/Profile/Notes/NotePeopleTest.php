<?php

namespace Tests\Feature\Profile\Notes;

use App\Models\FamilyChild;
use App\Models\FamilyMember;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class NotePeopleTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_and_edit_pages_only_offer_active_people_from_the_users_family(): void
    {
        $user = User::factory()->create();
        $member = FamilyMember::factory()->create(['family_id' => $user->family_id]);
        $child = FamilyChild::factory()->create(['family_id' => $user->family_id]);
        FamilyMember::factory()->create();
        FamilyChild::factory()->create();
        FamilyMember::factory()->create(['family_id' => $user->family_id])->delete();
        FamilyChild::factory()->create(['family_id' => $user->family_id])->delete();
        $note = Note::factory()->create(['user_id' => $user->id, 'family_id' => $user->family_id]);
        $note->attachedMembers()->sync([$member->id]);
        $note->attachedChildren()->sync([$child->id]);

        $this->actingAs($user)->get('/app/profile/notes/create')
            ->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Profile/Notes/Create')
            ->has('familyMembers', 1)->where('familyMembers.0.id', $member->id)
            ->has('familyChildren', 1)->where('familyChildren.0.id', $child->id));
        $this->actingAs($user)->get(route('profile.notes.edit', $note))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('note.family_member_ids', [$member->id])
            ->where('note.family_child_ids', [$child->id]));
    }

    public function test_create_persists_multiple_people_and_displays_them(): void
    {
        $user = User::factory()->create();
        $members = FamilyMember::factory()->count(2)->create(['family_id' => $user->family_id]);
        $children = FamilyChild::factory()->count(2)->create(['family_id' => $user->family_id]);
        $user->update(['family_member_id' => $members[0]->id]);

        $this->actingAs($user)->post(route('profile.notes.create'), [
            'title' => 'Family plans',
            'note_content' => 'Details',
            'type' => 'family',
            'family_member_ids' => $members->modelKeys(),
            'family_child_ids' => $children->modelKeys(),
        ])->assertRedirect(route('profile.notes.show', 'family-plans'));

        $note = Note::where('slug', 'family-plans')->firstOrFail();
        $this->assertEqualsCanonicalizing($members->modelKeys(), $note->attachedMembers()->pluck('family_members.id')->all());
        $this->assertEqualsCanonicalizing($children->modelKeys(), $note->attachedChildren()->pluck('family_children.id')->all());
        $this->actingAs($user)->get(route('profile.notes.show', $note))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('note.attached_members', 2)
            ->has('note.attached_children', 2)
            ->where('note.attached_members.0.name', $members[0]->name)
            ->where('note.attached_children.0.name', $children[0]->name));
    }

    public function test_note_can_be_created_without_attachments_or_a_creator_member_record(): void
    {
        $user = User::factory()->create(['family_member_id' => null]);

        $this->actingAs($user)->post(route('profile.notes.create'), [
            'title' => 'Personal note',
            'note_content' => 'Details',
        ])->assertRedirect(route('profile.notes.show', 'personal-note'));

        $note = Note::where('slug', 'personal-note')->firstOrFail();
        $this->assertSame($user->family_id, $note->family_id);
        $this->assertNull($note->family_member_id);
        $this->assertCount(0, $note->attachedMembers);
        $this->assertCount(0, $note->attachedChildren);
    }

    public function test_update_replaces_or_removes_people_and_preserves_omitted_lists(): void
    {
        $user = User::factory()->create();
        $members = FamilyMember::factory()->count(2)->create(['family_id' => $user->family_id]);
        $child = FamilyChild::factory()->create(['family_id' => $user->family_id]);
        $note = Note::factory()->create(['user_id' => $user->id, 'family_id' => $user->family_id]);
        $note->attachedMembers()->sync([$members[0]->id]);
        $note->attachedChildren()->sync([$child->id]);

        $this->actingAs($user)->put(route('profile.notes.update', $note), [
            'title' => 'Changed',
            'note_content' => 'Details',
            'family_member_ids' => [$members[1]->id],
            'family_child_ids' => [],
        ])->assertRedirect();
        $this->assertSame([$members[1]->id], $note->attachedMembers()->pluck('family_members.id')->all());
        $this->assertCount(0, $note->attachedChildren);

        $this->actingAs($user)->put(route('profile.notes.update', $note->refresh()), [
            'title' => 'Changed again',
            'note_content' => 'Details',
        ])->assertRedirect();
        $this->assertSame([$members[1]->id], $note->attachedMembers()->pluck('family_members.id')->all());
    }

    public function test_other_families_and_deleted_people_cannot_be_attached(): void
    {
        $user = User::factory()->create();
        $member = FamilyMember::factory()->create();
        $otherChild = FamilyChild::factory()->create();
        $child = FamilyChild::factory()->create(['family_id' => $user->family_id]);
        $child->delete();
        $note = Note::factory()->create(['user_id' => $user->id, 'family_id' => $user->family_id]);
        $payload = [
            'title' => 'Changed',
            'note_content' => 'Details',
            'family_member_ids' => [$member->id],
            'family_child_ids' => [$child->id, $otherChild->id],
        ];

        $this->actingAs($user)->post(route('profile.notes.create'), $payload)
            ->assertSessionHasErrors(['family_member_ids.0', 'family_child_ids.0', 'family_child_ids.1']);
        $this->actingAs($user)->put(route('profile.notes.update', $note), $payload)
            ->assertSessionHasErrors(['family_member_ids.0', 'family_child_ids.0', 'family_child_ids.1']);
        $this->assertSame($note->title, $note->fresh()->title);
        $this->assertDatabaseCount('family_note_members', 0);
        $this->assertDatabaseCount('family_note_children', 0);
    }

    public function test_legacy_attached_members_are_backfilled_only_for_the_same_family(): void
    {
        $user = User::factory()->create();
        $member = FamilyMember::factory()->create(['family_id' => $user->family_id]);
        $otherMember = FamilyMember::factory()->create();
        $note = Note::factory()->create(['family_id' => $user->family_id]);
        $otherNote = Note::factory()->create(['family_id' => $user->family_id]);
        DB::table('family_notes')->where('id', $note->id)->update(['attached_family_member_id' => $member->id]);
        DB::table('family_notes')->where('id', $otherNote->id)->update(['attached_family_member_id' => $otherMember->id]);

        $migration = require database_path('migrations/2026_12_28_200000_create_note_person_tables.php');
        $migration->down();
        $migration->up();

        $this->assertDatabaseHas('family_note_members', ['note_id' => $note->id, 'family_member_id' => $member->id]);
        $this->assertDatabaseMissing('family_note_members', ['note_id' => $otherNote->id, 'family_member_id' => $otherMember->id]);
    }
}
