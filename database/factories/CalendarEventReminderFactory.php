<?php

namespace Database\Factories;

use App\Models\CalendarEventReminder;
use App\Models\CalendarEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends Factory<CalendarEventReminder>
 */
class CalendarEventReminderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $calendarEvent = CalendarEvent::factory()->create(['has_reminder' => true]);
        $minutesBefore = $calendarEvent->reminder_minutes_before ?? 15;
        $sendAt = $calendarEvent->start_datetime?->copy()->subMinutes($minutesBefore);
        $remindeeId = User::factory()->create()->id;

        return [
            'calendar_event_id' => $calendarEvent->id,
            'remindee_id' => $remindeeId,
            'reminder_time' => $this->faker->randomElement(['5m', '10m', '15m', '30m', '1h']),
            'reminder_method' => $this->faker->randomElement(['email', 'sms', 'push', 'in_app']),
            'send_at' => $sendAt ?? now()->addDay(),
            'is_sent' => $this->faker->boolean(30),
            'sent_at' => $this->faker->optional(70)->dateTime(),
        ];
    }

    /**
     * Reminder that's already been sent
     */
    public function sent(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_sent' => true,
                'sent_at' => now()->subHours(rand(1, 24)),
            ];
        });
    }

    /**
     * Pending reminder (not sent)
     */
    public function pending(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_sent' => false,
                'sent_at' => null,
            ];
        });
    }

    /**
     * Email reminder method
     */
    public function emailReminder(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'reminder_method' => 'email',
            ];
        });
    }

    /**
     * Push notification reminder
     */
    public function pushReminder(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'reminder_method' => 'push',
            ];
        });
    }
}
