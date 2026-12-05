<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Work', 'slug' => 'work'],
            ['name' => 'Personal', 'slug' => 'personal'],
            ['name' => 'Medical', 'slug' => 'medical'],
            ['name' => 'Birthday', 'slug' => 'birthday'],
            ['name' => 'Holiday', 'slug' => 'holiday'],
            ['name' => 'Meeting', 'slug' => 'meeting'],
            ['name' => 'Appointment', 'slug' => 'appointment'],
            ['name' => 'Event', 'slug' => 'event'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']]
            );
        }
    }
}
