<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\Investor;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class MinimalDataSeeder extends Seeder
{
    private $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating minimal data (5 users)...');

        // Create 3 students
        $this->createStudents(3);
        
        // Create 2 investors
        $this->createInvestors(2);

        $this->command->info('Minimal data created successfully!');
    }

    private function createStudents(int $count): void
    {
        $this->command->info("Creating {$count} students...");

        $fields = [
            'Computer Science', 'Data Science', 'Software Engineering'
        ];

        $universities = [
            'MIT', 'Stanford University', 'UC Berkeley'
        ];

        for ($i = 0; $i < $count; $i++) {
            $user = User::create([
                'name' => $this->faker->name(),
                'email' => $this->faker->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'user_type' => 'student',
                'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            ]);

            Student::create([
                'user_id' => $user->id,
                'first_name' => $this->faker->firstName(),
                'last_name' => $this->faker->lastName(),
                'date_of_birth' => $this->faker->date('Y-m-d', '2005-01-01'),
                'gender' => $this->faker->randomElement(['Male', 'Female', 'Other']),
                'education_level' => $this->faker->randomElement(['Undergraduate', 'Graduate']),
                'field_of_study' => $this->faker->randomElement($fields),
                'university' => $this->faker->randomElement($universities),
                'graduation_year' => $this->faker->numberBetween(2024, 2027),
                'bio' => $this->generateStudentBio(),
                'profile_picture' => $this->faker->imageUrl(400, 400, 'people'),
                'linkedin_profile' => 'https://linkedin.com/in/' . $this->faker->userName(),
                'github_profile' => 'https://github.com/' . $this->faker->userName(),
                'website' => $this->faker->optional(0.7)->url(),
                'skills' => $this->generateSkills(),
                'interests' => $this->generateInterests(),
            ]);
        }
    }

    private function createInvestors(int $count): void
    {
        $this->command->info("Creating {$count} investors...");

        $companies = [
            'Sequoia Capital', 'Andreessen Horowitz', 'Kleiner Perkins'
        ];

        $jobTitles = [
            'Partner', 'Principal', 'Investment Director'
        ];

        for ($i = 0; $i < $count; $i++) {
            $user = User::create([
                'name' => $this->faker->name(),
                'email' => $this->faker->unique()->safeEmail(),
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'user_type' => 'investor',
                'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            ]);

            Investor::create([
                'user_id' => $user->id,
                'first_name' => $this->faker->firstName(),
                'last_name' => $this->faker->lastName(),
                'company_name' => $this->faker->randomElement($companies),
                'job_title' => $this->faker->randomElement($jobTitles),
                'bio' => $this->generateInvestorBio(),
                'profile_picture' => $this->faker->imageUrl(400, 400, 'people'),
                'linkedin_profile' => 'https://linkedin.com/in/' . $this->faker->userName(),
                'website' => $this->faker->optional(0.9)->url(),
                'investment_focus' => $this->generateInvestmentFocus(),
                'investment_stage' => $this->faker->randomElement(['Seed', 'Series A', 'Series B']),
                'min_investment_amount' => $this->faker->numberBetween(10000, 100000),
                'max_investment_amount' => $this->faker->numberBetween(100000, 1000000),
                'investment_range' => $this->faker->randomElement(['$10K - $100K', '$100K - $1M']),
                'investment_preferences' => $this->generateInvestmentPreferences(),
                'previously_invested_in' => $this->generateInvestmentFocus(),
                'is_verified' => $this->faker->boolean(90),
                'is_active' => true,
                'total_investments' => $this->faker->numberBetween(5, 50),
                'average_rating' => $this->faker->randomFloat(1, 3.5, 5.0),
            ]);
        }
    }

    private function generateStudentBio(): string
    {
        $templates = [
            "I'm a passionate {field} student at {university} with a strong interest in {interest}. I love working on {skill} projects and am always eager to learn new technologies.",
            "As a {field} major, I'm fascinated by {interest} and enjoy building {skill} applications. I'm currently working on innovative projects.",
            "I'm an ambitious {field} student who loves {interest}. With experience in {skill}, I'm passionate about technology and innovation.",
        ];

        $field = $this->faker->randomElement(['Computer Science', 'Data Science', 'Software Engineering']);
        $university = $this->faker->randomElement(['MIT', 'Stanford', 'UC Berkeley']);
        $interest = $this->faker->randomElement(['artificial intelligence', 'web development', 'machine learning']);
        $skill = $this->faker->randomElement(['Python', 'JavaScript', 'React']);

        $template = $this->faker->randomElement($templates);
        return str_replace(['{field}', '{university}', '{interest}', '{skill}'], 
                          [$field, $university, $interest, $skill], $template);
    }

    private function generateInvestorBio(): string
    {
        $templates = [
            "I'm a {title} at {company} focused on {focus} investments. With years of experience, I've helped multiple startups succeed.",
            "As a {title}, I specialize in {focus} and have invested in innovative companies. I'm particularly interested in emerging technologies.",
            "With extensive experience in venture capital, I focus on {focus} investments. I've been fortunate to work with successful startups.",
        ];

        $title = $this->faker->randomElement(['Partner', 'Principal', 'Investment Director']);
        $company = $this->faker->randomElement(['Sequoia Capital', 'Andreessen Horowitz', 'Kleiner Perkins']);
        $focus = $this->faker->randomElement(['early-stage', 'B2B SaaS', 'consumer tech', 'fintech']);

        $template = $this->faker->randomElement($templates);
        return str_replace(['{title}', '{company}', '{focus}'], 
                          [$title, $company, $focus], $template);
    }

    private function generateSkills(): array
    {
        $allSkills = [
            'Python', 'JavaScript', 'Java', 'React', 'Node.js', 'Machine Learning',
            'Data Analysis', 'AWS', 'Docker', 'Git', 'UI/UX Design'
        ];

        $count = $this->faker->numberBetween(3, min(6, count($allSkills)));
        return $this->faker->randomElements($allSkills, $count);
    }

    private function generateInterests(): array
    {
        $interests = [
            'Artificial Intelligence', 'Machine Learning', 'Web Development', 'Mobile Development',
            'Data Science', 'Startups', 'Innovation', 'Technology Trends'
        ];

        $count = $this->faker->numberBetween(2, min(4, count($interests)));
        return $this->faker->randomElements($interests, $count);
    }

    private function generateInvestmentFocus(): array
    {
        $focus = [
            'Artificial Intelligence', 'Machine Learning', 'SaaS', 'B2B Software',
            'Fintech', 'Healthcare Technology', 'EdTech', 'Mobile Apps'
        ];

        $count = $this->faker->numberBetween(2, min(4, count($focus)));
        return $this->faker->randomElements($focus, $count);
    }

    private function generateInvestmentPreferences(): array
    {
        $preferences = [
            'Early Stage', 'B2B Focus', 'Technical Founders', 'Scalable Business Models',
            'Innovation', 'Social Impact', 'Sustainability'
        ];

        $count = $this->faker->numberBetween(3, min(5, count($preferences)));
        return $this->faker->randomElements($preferences, $count);
    }
}
