<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;
use Illuminate\Support\Facades\Hash;

class NetworkingTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test students
        $student1 = User::create([
            'name' => 'Alice Johnson',
            'email' => 'alice@student.com',
            'password' => Hash::make('password'),
            'user_type' => 'student'
        ]);
        
        Student::create([
            'user_id' => $student1->id,
            'first_name' => 'Alice',
            'last_name' => 'Johnson',
            'field_of_study' => 'Computer Science',
            'education_level' => 'undergraduate',
            'university' => 'MIT',
            'bio' => 'Passionate about AI and machine learning'
        ]);

        $student2 = User::create([
            'name' => 'Bob Smith',
            'email' => 'bob@student.com',
            'password' => Hash::make('password'),
            'user_type' => 'student'
        ]);
        
        Student::create([
            'user_id' => $student2->id,
            'first_name' => 'Bob',
            'last_name' => 'Smith',
            'field_of_study' => 'Business Administration',
            'education_level' => 'graduate',
            'university' => 'Harvard',
            'bio' => 'Interested in entrepreneurship and startups'
        ]);

        // Create test mentors
        $mentor1 = User::create([
            'name' => 'Dr. Sarah Chen',
            'email' => 'sarah@mentor.com',
            'password' => Hash::make('password'),
            'user_type' => 'mentor'
        ]);
        
        Mentor::create([
            'user_id' => $mentor1->id,
            'first_name' => 'Sarah',
            'last_name' => 'Chen',
            'company_name' => 'TechCorp',
            'job_title' => 'Senior Software Engineer',
            'areas_of_expertise' => ['Machine Learning', 'Python', 'Data Science'],
            'industry_experience' => ['Technology', 'Healthcare'],
            'years_of_experience' => 8,
            'availability' => 'available',
            'bio' => 'Experienced ML engineer with passion for teaching'
        ]);

        $mentor2 = User::create([
            'name' => 'Mike Rodriguez',
            'email' => 'mike@mentor.com',
            'password' => Hash::make('password'),
            'user_type' => 'mentor'
        ]);
        
        Mentor::create([
            'user_id' => $mentor2->id,
            'first_name' => 'Mike',
            'last_name' => 'Rodriguez',
            'company_name' => 'StartupHub',
            'job_title' => 'Founder & CEO',
            'areas_of_expertise' => ['Business Strategy', 'Marketing', 'Fundraising'],
            'industry_experience' => ['Startups', 'E-commerce'],
            'years_of_experience' => 12,
            'availability' => 'available',
            'bio' => 'Serial entrepreneur helping others build successful businesses'
        ]);

        // Create test investors
        $investor1 = User::create([
            'name' => 'Jennifer Park',
            'email' => 'jennifer@investor.com',
            'password' => Hash::make('password'),
            'user_type' => 'investor'
        ]);
        
        Investor::create([
            'user_id' => $investor1->id,
            'first_name' => 'Jennifer',
            'last_name' => 'Park',
            'company_name' => 'Venture Capital Partners',
            'job_title' => 'Managing Partner',
            'investment_focus' => ['Technology', 'Healthcare', 'Fintech'],
            'investment_stage' => ['Seed', 'Series A', 'Series B'],
            'previously_invested_in' => ['TechStartup1', 'HealthTech2'],
            'bio' => 'VC professional focused on early-stage technology companies'
        ]);

        $investor2 = User::create([
            'name' => 'David Thompson',
            'email' => 'david@investor.com',
            'password' => Hash::make('password'),
            'user_type' => 'investor'
        ]);
        
        Investor::create([
            'user_id' => $investor2->id,
            'first_name' => 'David',
            'last_name' => 'Thompson',
            'company_name' => 'Angel Investors Network',
            'job_title' => 'Angel Investor',
            'investment_focus' => ['Education', 'Social Impact', 'Sustainability'],
            'investment_stage' => ['Pre-seed', 'Seed'],
            'previously_invested_in' => ['EduTech1', 'GreenStartup1'],
            'bio' => 'Angel investor passionate about education and social impact'
        ]);
    }
}
