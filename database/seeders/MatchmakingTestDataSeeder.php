<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;

class MatchmakingTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create matching students and investors for testing
        
        // Student 1: AI/ML Developer
        $student1 = User::firstOrCreate(
            ['email' => 'alex.chen@example.com'],
            [
                'name' => 'Alex Chen',
                'password' => Hash::make('password'),
                'user_type' => 'student',
                'email_verified_at' => now(),
            ]
        );
        
        Student::firstOrCreate(
            ['user_id' => $student1->id],
            [
                'first_name' => 'Alex',
                'last_name' => 'Chen',
                'field_of_study' => 'Computer Science',
                'university' => 'Stanford University',
                'bio' => 'Passionate AI researcher with expertise in machine learning and deep learning. Working on innovative solutions for healthcare and education.',
                'skills' => ['Python', 'Machine Learning', 'Deep Learning', 'TensorFlow', 'PyTorch', 'Computer Vision', 'Natural Language Processing'],
                'interests' => ['Artificial Intelligence', 'Healthcare Technology', 'Educational Technology', 'Data Science'],
            ]
        );
        
        // Student 2: FinTech Developer
        $student2 = User::firstOrCreate(
            ['email' => 'sarah.johnson@example.com'],
            [
                'name' => 'Sarah Johnson',
                'password' => Hash::make('password'),
                'user_type' => 'student',
                'email_verified_at' => now(),
            ]
        );
        
        Student::firstOrCreate(
            ['user_id' => $student2->id],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'field_of_study' => 'Finance & Technology',
                'university' => 'MIT',
                'bio' => 'FinTech enthusiast developing blockchain solutions and mobile payment systems. Focused on financial inclusion and digital banking.',
                'skills' => ['JavaScript', 'React', 'Node.js', 'Blockchain', 'Smart Contracts', 'Mobile Development', 'Financial Modeling'],
                'interests' => ['Financial Technology', 'Blockchain', 'Mobile Payments', 'Digital Banking', 'Cryptocurrency'],
            ]
        );
        
        // Student 3: GreenTech Entrepreneur
        $student3 = User::firstOrCreate(
            ['email' => 'marcus.rodriguez@example.com'],
            [
                'name' => 'Marcus Rodriguez',
                'password' => Hash::make('password'),
                'user_type' => 'student',
                'email_verified_at' => now(),
            ]
        );
        
        Student::firstOrCreate(
            ['user_id' => $student3->id],
            [
                'first_name' => 'Marcus',
                'last_name' => 'Rodriguez',
                'field_of_study' => 'Environmental Engineering',
                'university' => 'UC Berkeley',
                'bio' => 'Environmental engineer developing sustainable technology solutions. Creating IoT systems for smart cities and renewable energy.',
                'skills' => ['IoT', 'Arduino', 'Python', 'Environmental Science', 'Data Analysis', 'Project Management', 'Sustainability'],
                'interests' => ['Green Technology', 'Renewable Energy', 'Smart Cities', 'Environmental Sustainability', 'IoT'],
            ]
        );
        
        // Create matching investors
        
        // Investor 1: AI/ML Focus
        $investor1 = User::firstOrCreate(
            ['email' => 'jennifer.liu@example.com'],
            [
                'name' => 'Dr. Jennifer Liu',
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'email_verified_at' => now(),
            ]
        );
        
        Investor::firstOrCreate(
            ['user_id' => $investor1->id],
            [
                'first_name' => 'Jennifer',
                'last_name' => 'Liu',
                'company_name' => 'TechVentures Capital',
                'job_title' => 'Managing Partner',
                'bio' => 'Former Google AI researcher turned venture capitalist. Specializing in early-stage AI and machine learning startups.',
                'investment_focus' => ['Artificial Intelligence', 'Machine Learning', 'Healthcare Technology', 'Educational Technology'],
                'investment_preferences' => ['Python', 'Machine Learning', 'Deep Learning', 'Computer Vision', 'Natural Language Processing'],
                'investment_stage' => ['Seed', 'Series A'],
                'is_verified' => true,
                'is_active' => true,
                'total_investments' => 25,
                'average_rating' => 4.8,
            ]
        );
        
        // Investor 2: FinTech Focus
        $investor2 = User::firstOrCreate(
            ['email' => 'robert.kim@example.com'],
            [
                'name' => 'Robert Kim',
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'email_verified_at' => now(),
            ]
        );
        
        Investor::firstOrCreate(
            ['user_id' => $investor2->id],
            [
                'first_name' => 'Robert',
                'last_name' => 'Kim',
                'company_name' => 'FinTech Partners',
                'job_title' => 'Investment Director',
                'bio' => 'Former Goldman Sachs executive with deep expertise in financial technology and blockchain investments.',
                'investment_focus' => ['Financial Technology', 'Blockchain', 'Mobile Payments', 'Digital Banking', 'Cryptocurrency'],
                'investment_preferences' => ['JavaScript', 'React', 'Node.js', 'Blockchain', 'Smart Contracts', 'Mobile Development'],
                'investment_stage' => ['Pre-Seed', 'Seed', 'Series A'],
                'is_verified' => true,
                'is_active' => true,
                'total_investments' => 18,
                'average_rating' => 4.6,
            ]
        );
        
        // Investor 3: GreenTech Focus
        $investor3 = User::firstOrCreate(
            ['email' => 'emily.watson@example.com'],
            [
                'name' => 'Dr. Emily Watson',
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'email_verified_at' => now(),
            ]
        );
        
        Investor::firstOrCreate(
            ['user_id' => $investor3->id],
            [
                'first_name' => 'Emily',
                'last_name' => 'Watson',
                'company_name' => 'GreenTech Ventures',
                'job_title' => 'Principal',
                'bio' => 'Environmental scientist and clean technology investor. Focused on sustainable solutions and renewable energy startups.',
                'investment_focus' => ['Green Technology', 'Renewable Energy', 'Smart Cities', 'Environmental Sustainability', 'IoT'],
                'investment_preferences' => ['IoT', 'Arduino', 'Python', 'Environmental Science', 'Data Analysis', 'Sustainability'],
                'investment_stage' => ['Seed', 'Series A', 'Series B'],
                'is_verified' => true,
                'is_active' => true,
                'total_investments' => 32,
                'average_rating' => 4.9,
            ]
        );
        
        // Create matching mentors
        
        // Mentor 1: AI/ML Expert
        $mentor1 = User::firstOrCreate(
            ['email' => 'michael.zhang@example.com'],
            [
                'name' => 'Dr. Michael Zhang',
                'password' => Hash::make('password'),
                'user_type' => 'mentor',
                'email_verified_at' => now(),
            ]
        );
        
        Mentor::firstOrCreate(
            ['user_id' => $mentor1->id],
            [
                'first_name' => 'Michael',
                'last_name' => 'Zhang',
                'company_name' => 'Google AI',
                'job_title' => 'Senior Research Scientist',
                'bio' => 'Leading AI researcher with 15+ years of experience in machine learning and computer vision. Published 50+ papers in top-tier conferences.',
                'areas_of_expertise' => ['Machine Learning', 'Deep Learning', 'Computer Vision', 'Natural Language Processing', 'Python', 'TensorFlow', 'PyTorch'],
                'industry_experience' => ['Artificial Intelligence', 'Healthcare Technology', 'Educational Technology', 'Computer Science'],
                'years_of_experience' => 15,
                'availability' => 'Available for mentoring',
            ]
        );
        
        // Mentor 2: FinTech Expert
        $mentor2 = User::firstOrCreate(
            ['email' => 'lisa.thompson@example.com'],
            [
                'name' => 'Lisa Thompson',
                'password' => Hash::make('password'),
                'user_type' => 'mentor',
                'email_verified_at' => now(),
            ]
        );
        
        Mentor::firstOrCreate(
            ['user_id' => $mentor2->id],
            [
                'first_name' => 'Lisa',
                'last_name' => 'Thompson',
                'company_name' => 'Stripe',
                'job_title' => 'VP of Engineering',
                'bio' => 'FinTech veteran with expertise in payment systems, blockchain, and mobile applications. Led engineering teams at multiple successful startups.',
                'areas_of_expertise' => ['JavaScript', 'React', 'Node.js', 'Blockchain', 'Smart Contracts', 'Mobile Development', 'Financial Modeling'],
                'industry_experience' => ['Financial Technology', 'Blockchain', 'Mobile Payments', 'Digital Banking', 'Cryptocurrency'],
                'years_of_experience' => 12,
                'availability' => 'Available for mentoring',
            ]
        );
        
        // Mentor 3: GreenTech Expert
        $mentor3 = User::firstOrCreate(
            ['email' => 'david.park@example.com'],
            [
                'name' => 'David Park',
                'password' => Hash::make('password'),
                'user_type' => 'mentor',
                'email_verified_at' => now(),
            ]
        );
        
        Mentor::firstOrCreate(
            ['user_id' => $mentor3->id],
            [
                'first_name' => 'David',
                'last_name' => 'Park',
                'company_name' => 'Tesla Energy',
                'job_title' => 'Senior Engineer',
                'bio' => 'Environmental engineer and IoT expert with 10+ years in renewable energy and smart city solutions. Passionate about sustainable technology.',
                'areas_of_expertise' => ['IoT', 'Arduino', 'Python', 'Environmental Science', 'Data Analysis', 'Project Management', 'Sustainability'],
                'industry_experience' => ['Green Technology', 'Renewable Energy', 'Smart Cities', 'Environmental Sustainability', 'IoT'],
                'years_of_experience' => 10,
                'availability' => 'Available for mentoring',
            ]
        );
        
        // Create some sample projects for students
        
        // Project for Alex (AI/ML)
        $alexStudent = Student::where('user_id', $student1->id)->first();
        Project::firstOrCreate(
            ['student_id' => $alexStudent->id, 'title' => 'AI-Powered Medical Diagnosis System'],
            [
                'description' => 'Developing an AI system that can analyze medical images and provide preliminary diagnoses for various conditions.',
                'short_description' => 'AI-powered medical diagnosis system for healthcare professionals.',
                'category' => 'Artificial Intelligence',
                'funding_amount_needed' => 50000.00,
                'funding_stage' => ['Seed'],
                'development_stage' => ['Prototype'],
                'status' => 'active',
            ]
        );
        
        // Project for Sarah (FinTech)
        $sarahStudent = Student::where('user_id', $student2->id)->first();
        Project::firstOrCreate(
            ['student_id' => $sarahStudent->id, 'title' => 'Decentralized Payment Platform'],
            [
                'description' => 'Building a blockchain-based payment platform that enables fast, low-cost international money transfers.',
                'short_description' => 'Blockchain-based payment platform for international transfers.',
                'category' => 'Financial Technology',
                'funding_amount_needed' => 75000.00,
                'funding_stage' => ['Pre-Seed', 'Seed'],
                'development_stage' => ['MVP'],
                'status' => 'active',
            ]
        );
        
        // Project for Marcus (GreenTech)
        $marcusStudent = Student::where('user_id', $student3->id)->first();
        Project::firstOrCreate(
            ['student_id' => $marcusStudent->id, 'title' => 'Smart City Energy Management System'],
            [
                'description' => 'IoT-based system for optimizing energy consumption in smart cities using renewable energy sources.',
                'short_description' => 'IoT system for smart city energy optimization.',
                'category' => 'Green Technology',
                'funding_amount_needed' => 100000.00,
                'funding_stage' => ['Seed', 'Series A'],
                'development_stage' => ['Prototype'],
                'status' => 'active',
            ]
        );
        
        $this->command->info('Created 3 students, 3 investors, 3 mentors, and 3 projects with matching profiles!');
        $this->command->info('Students: Alex Chen (AI/ML), Sarah Johnson (FinTech), Marcus Rodriguez (GreenTech)');
        $this->command->info('Investors: Dr. Jennifer Liu (AI/ML), Robert Kim (FinTech), Dr. Emily Watson (GreenTech)');
        $this->command->info('Mentors: Dr. Michael Zhang (AI/ML), Lisa Thompson (FinTech), David Park (GreenTech)');
    }
}
