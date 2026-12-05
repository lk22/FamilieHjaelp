<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * This will create families, family members, users for each member,
     * and children for each family.
     */
    public function run(): void {
        $startTime = microtime(true);
        $this->renderFamilieHjaelpTerminalLogo();
        // make sure we are not in production before seeding
        if (app()->environment('production')) {
            die("You are in production mode, you cannot seed the database");
        }

        echo "Disabling foreing key checks in the database";

        // Disable foreign key checks to allow truncating and seeding tables without constraint issues
        $this->disableForeignKeyChecks();

        echo "\n\nForeign key checks disabled";

        // Seed categories first
        echo "\n\nSeeding categories";
        $this->call(CategorySeeder::class);

        echo "\n\n Creating Demo family";
        $family = \App\Models\Family::factory()->create(
            [
                'name' => 'Laursen Knudsen',
                'family_size' => 3,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
                'children_count' => 1,
            ]
        );

        echo "\n\nSeeding Family members";
        echo "\n--------------------------------------------------------";

        $mainParentUser = \App\Models\User::factory()->create([
            'email' => 'leoknudsen30@example.com',
            'password' => bcrypt('password'),
            'name' => 'Leo Knudsen',
            'has_completed_onboarding' => true,
            'family_id' => $family->id,
            'family_child_id' => null,
            'is_admin' => false
        ]);
        echo "\n Parent " . $mainParentUser->name . " created in family " . $family->name;

        $partnerUser = \App\Models\User::factory()->create([
            'email' => 'partner@familiehjælp.com',
            'password' => bcrypt('password'),
            'name' => 'Partner Name',
            'has_completed_onboarding' => true,
            'family_id' => $family->id,
            'family_member_id' => null,
            'family_child_id' => null,
            'is_admin' => false
        ]);

        echo "\n Partner " . $partnerUser->name . " created in family " . $family->name;

        $demoFamilyMembers = [];

        $demoFamilyMembers = $family->members()->createMany([
            [
                'family_id' => $family->id,
                'name' => 'Leo Knudsen',
                'family_role' => 'Far',
                'age' => 33,
                'email' => 'leoknudsen30@example.com',
                'attached_email' => 'leoknudsen30@example.com',
                'user_id' => $mainParentUser->id,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null
            ],
            [
                'family_id' => $family->id,
                'name' => 'Partner Name',
                'family_role' => 'Mor',
                'age' => 30,
                'email' => 'partner@example.com',
                'attached_email' => 'partner@example.com',
                'user_id' => $partnerUser->id,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null
            ]
        ]);

        echo "\n Creating Demo child";

        $child = $family->children()->create([
            'family_id' => $family->id,
            'name' => 'Olivia Laursen Knudsen.',
            'age_year' => 5,
            'age_months' => 6,
            'age_weeks' => 2,
            'needs_user_access' => false,
            'use_attached_parent_email' => true,
            'attached_parent_email' => 'leoknudsen30@example.com',
            'child_email' => 'leoknudsen30jr@example.com',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null
        ]);

        echo "\n Demo child " . $child->name . " created in family " . $family->name;

        echo "\n Created " . count($demoFamilyMembers) . " demo family members for " . $family->name;

        $demoParents = \App\Models\FamilyMember::where('family_id', $family->id)->with('user', 'family')->get();

        foreach ($demoParents as $parent) {
            $demoNotes = \App\Models\Note::factory(rand(1, 5))->create([
                'family_id' => $parent->family->id,
                'user_id' => $parent->user->id,
                'family_member_id' => $parent->id,
                'attached_family_member_id' => $parent->id,
                'is_important' => rand(0,1),
                'title' => fake()->sentence(),
                'slug' => fake()->slug(),
                'note_content' => fake()->paragraph(),
                'locale' => rand(0, 1) === 1 ? 'da' : 'en',
                'type' => fake()->randomElement(['general', 'health', 'appointment']),
            ]);
        }



        echo "\n---------------------------------------------------------------------------";

        foreach ($demoNotes as $note) {
            echo "\nCreating note for following family " . $family->name . " with title " . $note->title;
        }

        echo "\n Created " . count($demoNotes) . " demo notes for " . $family->name;

        echo "\n---------------------------------------------------------------------------";
        echo "\n Creating calendar events for " . $family->name;
        echo "\n---------------------------------------------------------------------------";

        foreach ($demoParents as $parent) {
            // Create 3-5 calendar events per parent
            $calendarEventsCount = rand(3, 5);
            $calendarEvents = \App\Models\CalendarEvent::factory($calendarEventsCount)->create([
                'user_id' => $parent->user->id,
                'family_id' => $family->id,
                'tagged_family_member_id' => $parent->id,
            ]);

            foreach ($calendarEvents as $event) {
                echo "\n Creating calendar event: " . $event->title . " scheduled for " . $event->start_datetime;

                // Add reminders if the event has reminders enabled
                if ($event->has_reminder && $event->reminder_minutes_before) {
                    $reminder = \App\Models\CalendarEventReminder::factory()->create([
                        'calendar_event_id' => $event->id,
                        'reminder_method' => fake()->randomElement(['email', 'sms', 'push', 'in_app']),
                        'send_at' => $event->start_datetime->copy()->subMinutes($event->reminder_minutes_before),
                        'is_sent' => rand(0, 1) === 1,
                        'sent_at' => rand(0, 1) === 1 ? now()->subHours(rand(1, 24)) : null,
                    ]);
                    echo "\n   └─ Reminder added: " . $reminder->reminder_method . " at " . $reminder->reminder_time;
                }

                // Add attendees from the same family
                $attendeeCount = rand(1, count($demoParents));
                $attendees = $demoParents->random($attendeeCount);

                foreach ($attendees as $attendee) {
                    if ($attendee->id !== $event->tagged_family_member_id) {
                        \App\Models\CalendarEventAttendee::factory()->create([
                            'calendar_event_id' => $event->id,
                            'family_member_id' => $attendee->id,
                            'response_status' => fake()->randomElement(['pending', 'accepted', 'declined', 'tentative']),
                        ]);
                        echo "\n   └─ Attendee added: " . $attendee->name;
                    }
                }
            }

            echo "\n Created " . $calendarEventsCount . " calendar events for " . $parent->name;
        }

        echo "\n---------------------------------------------------------------------------";

        $families = \App\Models\Family::factory(10)->create();
        echo "\n-------------------------------------------------------------";
        echo "\n Creating additional demo families";
        echo "\n-------------------------------------------------------------";

        foreach ($families as $family) {
            echo "\n\nSeeding family " . $family->name;
            echo "\n\nSeeding family members for " . $family->name;
            \App\Models\FamilyMember::factory(rand(1, 2))->create([
                'name' => fake()->name(),
                'family_id' => $family->id
            ]);

            echo "\n Created " . count($family->members) . " family members for " . $family->name;

            foreach ($family->members as $member) {
                echo "\n Creating user for family member " . $member->name;
                \App\Models\User::factory()->create([
                    'email' => $member->email,
                    'password' => bcrypt('password'),
                    'name' => $member->name,
                    'has_completed_onboarding' => true,
                    'family_id' => $member->family_id,
                    'family_member_id' => $member->id
                ]);
            }

            echo "\n\nSeeding children for " . $family->name;

            \App\Models\FamilyChild::factory(rand(1,5))->create([
                'family_id' => $family->id
            ]);

            foreach ($family->children as $child) {
                echo "\n Creating user for child " . $child->name;
                if ( $child->needs_user_access || ($child->needs_user_access && $child->use_attached_parent_email ) ) {
                    \App\Models\User::factory()->create([
                        'email' => $child->attached_parent_email ?? $child->child_email,
                        'password' => bcrypt('password'),
                        'name' => $child->name,
                        'has_completed_onboarding' => true,
                        'family_id' => $child->family_id,
                        'family_child_id' => $child->id,
                    ]);
                }
            }

            echo "\n Creating calendar events for " . $family->name;
            $familyMembers = $family->members()->with('user')->get();

            foreach ($familyMembers as $member) {
                if ($member->user) {
                    // Create 2-3 calendar events per member
                    $eventCount = rand(2, 3);
                    $events = \App\Models\CalendarEvent::factory($eventCount)->create([
                        'user_id' => $member->user->id,
                        'family_id' => $family->id,
                        'tagged_family_member_id' => $member->id,
                    ]);

                    foreach ($events as $event) {
                        // Add reminders if applicable
                        if ($event->has_reminder && $event->reminder_minutes_before) {
                            \App\Models\CalendarEventReminder::factory()->create([
                                'calendar_event_id' => $event->id,
                                'reminder_method' => fake()->randomElement(['email', 'sms', 'push']),
                                'send_at' => $event->start_datetime->copy()->subMinutes($event->reminder_minutes_before),
                                'is_sent' => rand(0, 1) === 1,
                            ]);
                        }

                        // Add attendees from the same family
                        if ($familyMembers->count() > 1) {
                            $otherMembers = $familyMembers->where('id', '!=', $member->id)->random(rand(0, 1));
                            foreach ($otherMembers as $attendee) {
                                \App\Models\CalendarEventAttendee::factory()->create([
                                    'calendar_event_id' => $event->id,
                                    'family_member_id' => $attendee->id,
                                    'response_status' => fake()->randomElement(['pending', 'accepted', 'declined']),
                                ]);
                            }
                        }
                    }
                }
            }

            echo "\n Finished seeding family " . $family->name;
            echo "\n--------------------------------------------------------";
        }

        echo "\n\n Demo data seeded successfully";
        echo "Data seeding took: " . (microtime(true) - $startTime) . " seconds";
    }

    /**
     *
     *
     * @return void
     */
    private function disableForeignKeyChecks(): void {
        // Disable foreign key constraints temporarily for PostgreSQL
        DB::statement('SET session_replication_role = replica');

        // Truncate tables in the correct order (reverse of foreign key dependencies)
        // Note: parent_activities references family_members, so truncate it first
        DB::statement('TRUNCATE TABLE calendar_event_reminders RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE calendar_event_attendees RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE calendar_events RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE family_notes RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE parent_activities RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE family_children RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE family_members RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE users RESTART IDENTITY CASCADE');
        DB::statement('TRUNCATE TABLE families RESTART IDENTITY CASCADE');

        // Re-enable foreign key constraints
        DB::statement('SET session_replication_role = default');
    }

    private function renderFamilieHjaelpTerminalLogo(): void {
        $logoPath = base_path('public/images/logo.svg');

        // Create a text-based representation inspired by the SVG logo
        $logo = <<<'ASCII'

    ╔═══════════════════════════════════════════════════════════════════════════╗
    ║                                                                           ║
    ║                          FamilieHjælp                                     ║
    ║                                                                           ║
    ║                      Seeding Database Families                            ║
    ║                                                                           ║
    ║                      Brought to life with care                            ║
    ║                                                                           ║
    ╚═══════════════════════════════════════════════════════════════════════════╝

    ASCII;
        echo $logo . "\n";
    }
}
