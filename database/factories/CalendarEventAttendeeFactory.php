<?php

namespace Database\Factories;

use App\Models\CalendarEventAttendee;
use App\Models\CalendarEvent;
use App\Models\FamilyMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CalendarEventAttendee>
 */
class CalendarEventAttendeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'calendar_event_id' => CalendarEvent::factory(),
            'family_member_id' => FamilyMember::factory(),
            'response_status' => $this->faker->randomElement(['pending', 'accepted', 'declined', 'tentative']),
        ];
    }

    /**
     * Attendee has accepted
     */
    public function accepted(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'response_status' => 'accepted',
            ];
        });
    }

    /**
     * Attendee has declined
     */
    public function declined(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'response_status' => 'declined',
            ];
        });
    }

    /**
     * Attendee is tentative
     */
    public function tentative(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'response_status' => 'tentative',
            ];
        });
    }

    /**
     * Attendee response is still pending
     */
    public function pending(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'response_status' => 'pending',
            ];
        });
    }
}
