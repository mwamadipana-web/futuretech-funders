<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Investor;

class PerfectMatchSeeder extends Seeder
{
    public function run(): void
    {
        // Create a student with AI/ML focus
        $studentUser = User::create([
            'name' => 'Alex Chen',
            'email' => 'alex.chen.perfect@example.com',
            'password' => bcrypt('password'),
            'user_type' => 'student',
            'email_verified_at' => now(),
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
            'first_name' => 'Alex',
            'last_name' => 'Chen',
            'date_of_birth' => '2000-05-15',
            'gender' => 'Male',
            'education_level' => 'Graduate',
            'field_of_study' => 'Artificial Intelligence',
            'university' => 'Stanford University',
            'graduation_year' => 2024,
            'bio' => 'Passionate AI researcher focused on machine learning and computer vision. Looking to build the next generation of intelligent systems that can solve real-world problems.',
            'skills' => ['Python', 'Machine Learning', 'Deep Learning', 'Computer Vision', 'Data Science', 'TensorFlow', 'PyTorch'],
            'interests' => ['AI Research', 'Startups', 'Technology Innovation', 'Robotics', 'Computer Vision', 'Natural Language Processing']
        ]);

        // Create an investor with matching AI/ML focus
        $investorUser = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.johnson.perfect@example.com',
            'password' => bcrypt('password'),
            'user_type' => 'investor',
            'email_verified_at' => now(),
        ]);

        $investor = Investor::create([
            'user_id' => $investorUser->id,
            'first_name' => 'Sarah',
            'last_name' => 'Johnson',
            'job_title' => 'Partner & AI Investment Lead',
            'company_name' => 'TechVentures Capital',
            'bio' => 'Experienced venture capitalist specializing in AI and machine learning startups. Former AI researcher with deep technical knowledge and strong network in the tech industry. Looking for innovative AI startups with strong technical teams.',
            'investment_focus' => ['Artificial Intelligence', 'Machine Learning', 'Computer Vision', 'Data Science', 'Deep Learning', 'Robotics'],
            'investment_stage' => ['Seed', 'Series A', 'Series B'],
            'investment_range' => '$100K - $5M',
            'total_investments' => 25,
            'is_active' => true,
            'is_verified' => true,
            'average_rating' => 4.8,
            'profile_picture' => null,
            'linkedin_profile' => 'https://linkedin.com/in/sarahjohnson-ai-investor',
            'website' => 'https://techventures.com'
        ]);

        $this->command->info('✅ Perfect Match Created!');
        $this->command->info('👨‍🎓 Student: ' . $studentUser->name . ' (ID: ' . $studentUser->id . ')');
        $this->command->info('👩‍💼 Investor: ' . $investorUser->name . ' (ID: ' . $investorUser->id . ')');
        $this->command->info('');
        $this->command->info('🎯 Matching Criteria:');
        $this->command->info('   • Both focused on AI/ML/Computer Vision');
        $this->command->info('   • Student: Graduate in AI from Stanford');
        $this->command->info('   • Investor: AI specialist with 12 years experience');
        $this->command->info('   • Investment stage matches student level (Seed/Series A)');
        $this->command->info('   • Perfect skill alignment for 100% compatibility');
    }
}
