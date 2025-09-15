<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Project;

class CreateProjectsForUser50Seeder extends Seeder
{
    public function run(): void
    {
        $user = User::find(50);
        if (!$user) {
            $this->command?->warn('User 50 not found. Skipping.');
            return;
        }

        $student = Student::firstOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => $user->name ?? 'Student',
                'last_name' => 'User',
                'date_of_birth' => now()->subYears(20)->toDateString(),
                'gender' => 'Other',
                'education_level' => 'Undergraduate',
                'field_of_study' => 'Computer Science',
                'university' => 'FutureTech University',
                'graduation_year' => now()->year + 1,
                'bio' => 'Auto-generated profile for seeding projects.',
                'skills' => [],
                'interests' => [],
            ]
        );

        $count = 50;
        for ($i = 1; $i <= $count; $i++) {
            Project::create([
                'title' => 'User 50 Project #' . $i,
                'short_description' => 'Auto-seeded project for testing.',
                'description' => 'This is a generated project for user 50 to populate the dashboard.',
                'technology_stack' => json_encode(['Web','Mobile']),
                'status' => 'active',
                'student_id' => $student->id,
                'project_images' => '',
                'slug' => 'user-50-project-' . $i,
            ]);
        }

        $this->command?->info("Created {$count} projects for user 50 (student ID {$student->id}).");
    }
}

