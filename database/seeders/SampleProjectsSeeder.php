<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleProjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing students or create one if none exist
        $students = Student::all();
        
        if ($students->isEmpty()) {
            // Create a test user and student if none exist
            $user = User::firstOrCreate(
                ['email' => 'student@example.com'],
                [
                    'name' => 'Test Student',
                    'email' => 'student@example.com',
                    'password' => bcrypt('password'), // Add default password
                    'email_verified_at' => now(), // Mark email as verified
                ]
            );
            
            $student = Student::create([
                'user_id' => $user->id,
                'first_name' => 'Test',
                'last_name' => 'Student',
                'university' => 'Test University',
                'field_of_study' => 'Computer Science',
                'graduation_year' => 2026,
                'bio' => 'A passionate student developer working on innovative projects.',
            ]);
            
            $students = collect([$student]);
        }

        // Create sample projects with diverse image sources
        $projects = [
            [
                'title' => 'Mobile App for Campus Safety: Student Innovation',
                'short_description' => 'A comprehensive mobile application designed to enhance campus security through real-time incident reporting, emergency alerts, and safety tips.',
                'description' => 'A comprehensive mobile application designed to enhance campus security through real-time incident reporting, emergency alerts, and safety tips.',
                'technology_stack' => ['React Native', 'Node.js', 'MongoDB', 'AWS'],
                'status' => 'active',
                'student_id' => $students->first()->id,
                'project_images' => 'img/latest-preview/lp-1.jpg',
            ],
            [
                'title' => 'AI-Powered Learning Platform: Student Innovation Project',
                'short_description' => 'An intelligent learning management system that adapts to individual student needs using machine learning algorithms.',
                'description' => 'An intelligent learning management system that adapts to individual student needs using machine learning algorithms.',
                'status' => 'active',
                'student_id' => $students->first()->id,
                'project_images' => 'img/latest-preview/lp-2.jpg',
            ],
            [
                'title' => 'Green Energy Startup: Solar Panel Innovation Project',
                'short_description' => 'Revolutionary solar panel design that increases efficiency by 40% while reducing manufacturing costs.',
                'description' => 'Revolutionary solar panel design that increases efficiency by 40% while reducing manufacturing costs.',
                'status' => 'active',
                'student_id' => $students->first()->id,
                'project_images' => 'img/latest-preview/lp-3.jpg',
            ],
            [
                'title' => 'Blockchain-Based Supply Chain Transparency Platform',
                'short_description' => 'A decentralized platform for tracking and verifying the authenticity of products throughout the supply chain.',
                'description' => 'A decentralized platform for tracking and verifying the authenticity of products throughout the supply chain.',
                'status' => 'active',
                'student_id' => $students->first()->id,
                'project_images' => 'img/latest-preview/lp-4.jpg',
            ],
        ];

        foreach ($projects as $projectData) {
            Project::create($projectData);
        }

        $this->command->info('Sample projects created successfully!');
    }
}
