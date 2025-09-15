<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->withPersonalTeam()->create();

        // Create test user only if it doesn't exist
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'), // Add default password
                'email_verified_at' => now(), // Mark email as verified
            ]
        );

        // Seed sample projects for the dynamic welcome page
        $this->call([
            SampleProjectsSeeder::class,
            MentorSeeder::class,
            StudentSeeder::class,
            InvestorSeeder::class,
            CreateProjectsForUser50Seeder::class,
        ]);
    }
}
