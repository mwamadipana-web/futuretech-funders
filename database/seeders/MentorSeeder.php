<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mentor;
use App\Models\User;

class MentorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 mentors with enhanced data
        $mentors = [
            [
                'first_name' => 'Dr. Sarah',
                'last_name' => 'Johnson',
                'company_name' => 'Tech Innovations Inc.',
                'job_title' => 'Chief Technology Officer',
                'bio' => 'Experienced CTO with 15+ years in AI/ML and software architecture. Passionate about mentoring the next generation of tech leaders.',
                'areas_of_expertise' => ['Artificial Intelligence', 'Machine Learning', 'Software Architecture', 'Team Leadership'],
                'industry_experience' => ['Technology', 'Healthcare', 'Finance'],
                'years_of_experience' => 15,
                'availability' => '2-4 hours per week',
                'linkedin_profile' => 'https://linkedin.com/in/sarah-johnson-cto',
                'website' => 'https://techinnovations.com'
            ],
            [
                'first_name' => 'Prof. Michael',
                'last_name' => 'Chen',
                'company_name' => 'Stanford University',
                'job_title' => 'Professor of Computer Science',
                'bio' => 'Distinguished professor specializing in blockchain technology and distributed systems. Published author and industry advisor.',
                'areas_of_expertise' => ['Blockchain', 'Distributed Systems', 'Cryptocurrency', 'Research'],
                'industry_experience' => ['Academia', 'Technology', 'Finance'],
                'years_of_experience' => 20,
                'availability' => '1-2 hours per week',
                'linkedin_profile' => 'https://linkedin.com/in/michael-chen-prof',
                'website' => 'https://stanford.edu/~mchen'
            ],
            [
                'first_name' => 'Dr. Emily',
                'last_name' => 'Rodriguez',
                'company_name' => 'Data Science Solutions',
                'job_title' => 'Principal Data Scientist',
                'bio' => 'Leading data scientist with expertise in predictive analytics and big data. Former Google and Microsoft employee.',
                'areas_of_expertise' => ['Data Science', 'Predictive Analytics', 'Big Data', 'Python'],
                'industry_experience' => ['Technology', 'Healthcare', 'E-commerce'],
                'years_of_experience' => 12,
                'availability' => '2-4 hours per week',
                'linkedin_profile' => 'https://linkedin.com/in/emily-rodriguez-ds',
                'website' => 'https://datasciencesolutions.com'
            ],
            [
                'first_name' => 'Alex',
                'last_name' => 'Thompson',
                'company_name' => 'WebDev Masters',
                'job_title' => 'Senior Full-Stack Developer',
                'bio' => 'Full-stack developer with expertise in modern web technologies. Open source contributor and tech community leader.',
                'areas_of_expertise' => ['Web Development', 'React', 'Node.js', 'DevOps'],
                'industry_experience' => ['Technology', 'Startups', 'E-commerce'],
                'years_of_experience' => 10,
                'availability' => 'Flexible',
                'linkedin_profile' => 'https://linkedin.com/in/alex-thompson-dev',
                'website' => 'https://webdevmasters.com'
            ],
            [
                'first_name' => 'Dr. James',
                'last_name' => 'Wilson',
                'company_name' => 'MedTech Innovations',
                'job_title' => 'Chief Medical Officer',
                'bio' => 'Medical doctor and technology entrepreneur. Expert in healthcare technology and medical device development.',
                'areas_of_expertise' => ['Healthcare Technology', 'Medical Devices', 'Regulatory Affairs', 'Clinical Research'],
                'industry_experience' => ['Healthcare', 'Technology', 'Pharmaceuticals'],
                'years_of_experience' => 18,
                'availability' => '1-2 hours per week',
                'linkedin_profile' => 'https://linkedin.com/in/james-wilson-cmo',
                'website' => 'https://medtechinnovations.com'
            ],
            [
                'first_name' => 'Lisa',
                'last_name' => 'Zhang',
                'company_name' => 'FinTech Solutions',
                'job_title' => 'VP of Engineering',
                'bio' => 'Engineering leader with deep expertise in financial technology and payment systems. Former PayPal and Stripe engineer.',
                'areas_of_expertise' => ['FinTech', 'Payment Systems', 'Security', 'Scalability'],
                'industry_experience' => ['Finance', 'Technology', 'Banking'],
                'years_of_experience' => 14,
                'availability' => '2-4 hours per week',
                'linkedin_profile' => 'https://linkedin.com/in/lisa-zhang-vp',
                'website' => 'https://fintechsolutions.com'
            ],
            [
                'first_name' => 'Dr. Robert',
                'last_name' => 'Brown',
                'company_name' => 'GreenTech Ventures',
                'job_title' => 'Chief Sustainability Officer',
                'bio' => 'Environmental scientist and clean technology expert. Passionate about sustainable innovation and climate solutions.',
                'areas_of_expertise' => ['Clean Technology', 'Sustainability', 'Environmental Science', 'Renewable Energy'],
                'industry_experience' => ['Energy', 'Technology', 'Environmental'],
                'years_of_experience' => 16,
                'availability' => 'Flexible',
                'linkedin_profile' => 'https://linkedin.com/in/robert-brown-cso',
                'website' => 'https://greentechventures.com'
            ],
            [
                'first_name' => 'Maria',
                'last_name' => 'Garcia',
                'company_name' => 'EdTech Innovations',
                'job_title' => 'Head of Product',
                'bio' => 'Product leader with expertise in educational technology and user experience design. Former teacher turned tech entrepreneur.',
                'areas_of_expertise' => ['Product Management', 'EdTech', 'User Experience', 'Learning Design'],
                'industry_experience' => ['Education', 'Technology', 'Startups'],
                'years_of_experience' => 11,
                'availability' => '2-4 hours per week',
                'linkedin_profile' => 'https://linkedin.com/in/maria-garcia-product',
                'website' => 'https://edtechinnovations.com'
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Kim',
                'company_name' => 'GameDev Studios',
                'job_title' => 'Lead Game Developer',
                'bio' => 'Game development expert with experience in mobile and console gaming. Indie game developer and industry veteran.',
                'areas_of_expertise' => ['Game Development', 'Unity', 'C#', 'Game Design'],
                'industry_experience' => ['Gaming', 'Technology', 'Entertainment'],
                'years_of_experience' => 13,
                'availability' => 'Flexible',
                'linkedin_profile' => 'https://linkedin.com/in/david-kim-gamedev',
                'website' => 'https://gamedevstudios.com'
            ],
            [
                'first_name' => 'Dr. Jennifer',
                'last_name' => 'Lee',
                'company_name' => 'BioTech Research',
                'job_title' => 'Senior Research Scientist',
                'bio' => 'Biotechnology researcher with expertise in drug discovery and molecular biology. Published in top-tier scientific journals.',
                'areas_of_expertise' => ['Biotechnology', 'Drug Discovery', 'Molecular Biology', 'Research'],
                'industry_experience' => ['Biotechnology', 'Pharmaceuticals', 'Research'],
                'years_of_experience' => 17,
                'availability' => '1-2 hours per week',
                'linkedin_profile' => 'https://linkedin.com/in/jennifer-lee-research',
                'website' => 'https://biotechresearch.com'
            ]
        ];

        foreach ($mentors as $mentorData) {
            // Create user first
            $user = User::create([
                'name' => $mentorData['first_name'] . ' ' . $mentorData['last_name'],
                'email' => strtolower($mentorData['first_name'] . '.' . $mentorData['last_name'] . '@example.com'),
                'password' => bcrypt('password'),
                'user_type' => 'mentor',
                'email_verified_at' => now(),
            ]);

            // Create mentor profile
            Mentor::create([
                'user_id' => $user->id,
                'first_name' => $mentorData['first_name'],
                'last_name' => $mentorData['last_name'],
                'company_name' => $mentorData['company_name'],
                'job_title' => $mentorData['job_title'],
                'bio' => $mentorData['bio'],
                'profile_picture' => null,
                'linkedin_profile' => $mentorData['linkedin_profile'],
                'website' => $mentorData['website'],
                'areas_of_expertise' => $mentorData['areas_of_expertise'],
                'industry_experience' => $mentorData['industry_experience'],
                'years_of_experience' => $mentorData['years_of_experience'],
                'availability' => $mentorData['availability'],
            ]);
        }

        $this->command->info('10 mentors created successfully!');
    }
}
