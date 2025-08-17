<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\News;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str; // Importing Str class

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create(); // Commenting out the existing line

       User::firstOrCreate(
    ['email' => 'unique_test_user_5@example.com'],
    [
        'name' => 'Test User',
        'email_verified_at' => now(),
        'password' => bcrypt('password'),
        'remember_token' => Str::random(10),
    ]
);


        // Seed Projects, News, and Events
        Project::factory(5)->create();
        News::factory(5)->create();
        Event::factory()->create([
            'title' => 'Sample Event',
            'description' => 'This is a sample event description.',
            'start_date' => now(),
            'end_date' => now()->addDays(5),
            'location' => 'Sample Location',
        ]);
    }
}
