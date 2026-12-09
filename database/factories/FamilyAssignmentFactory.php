<?php

namespace Database\Factories;

use App\Models\CalendarEvent;
use App\Models\Family;
use App\Models\FamilyAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FamilyAssignment>
 */
class FamilyAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'locale' => 'da',
            'user_id' => User::factory(),
            'family_id' => Family::factory(),
            'calendar_event_id' => CalendarEvent::factory(),
            'assigned_member_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'is_completed' => false,
            'is_archived' => false,
            'is_important' => false,
            'completed_at' => null,
            'archived_at' => null,
        ];
    }
}
