<?php

namespace Database\Factories;

use App\Models\CalendarEvent;
use Illuminate\Support\Str;
use App\Models\Family;
use App\Models\User;
use App\Models\FamilyMember;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CalendarEvent>
 */
class CalendarEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('now', '+3 months');
        $endDate = (clone $startDate)->modify('+' . rand(30, 120) . ' minutes');
        $isRecurring = $this->faker->boolean(20);
        $hasReminder = $this->faker->boolean(70);

        $title = $this->faker->sentence(3);

        $slug = Str::slug($title);

        return [
            'user_id' => User::factory(),
            'family_id' => Family::factory(),
            'tagged_family_member_id' => FamilyMember::factory(),
            'title' => $title,
            'slug' => $slug,
            'start_datetime' => $startDate,
            'end_datetime' => $endDate,
            'is_all_day' => $this->faker->boolean(20),
            'category_id' => Category::inRandomOrder()->first()?->id ?? 1,
            'color_code' => $this->faker->hexColor(),
            'location' => $this->faker->address(),
            'has_reminder' => $hasReminder,
            'reminder_minutes_before' => $hasReminder ? $this->faker->randomElement([5, 10, 15, 30, 60]) : 0,
            'is_recurring' => $isRecurring,
            'recurrence_pattern' => $isRecurring ? $this->faker->randomElement(['daily', 'weekly', 'monthly', 'yearly']) : 'none',
            'is_archived' => false,
        ];
    }

    /**
     * Event with reminders
     */
    public function withReminder(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'has_reminder' => true,
                'reminder_minutes_before' => $this->faker->randomElement([5, 10, 15, 30, 60]),
            ];
        });
    }

    /**
     * All-day event
     */
    public function allDay(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_all_day' => true,
                'reminder_minutes_before' => null,
            ];
        });
    }

    /**
     * Recurring event
     */
    public function recurring(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_recurring' => true,
                'recurrence_pattern' => $this->faker->randomElement(['daily', 'weekly', 'monthly']),
            ];
        });
    }

    /**
     * Archived event
     */
    public function archived(): self
    {
        return $this->state(function (array $attributes) {
            return [
                'is_archived' => true,
            ];
        });
    }
}
