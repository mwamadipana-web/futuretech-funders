<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Investor;
use App\Models\Mentor;
use App\Models\User;

class FreshInvestorMentorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing investors and mentors
        $this->command->info('Clearing existing investors and mentors...');
        
        // Delete investors and their users
        $investorUsers = User::where('user_type', 'investor')->get();
        foreach ($investorUsers as $user) {
            $user->investor()->delete();
            $user->delete();
        }
        
        // Delete mentors and their users
        $mentorUsers = User::where('user_type', 'mentor')->get();
        foreach ($mentorUsers as $user) {
            $user->mentor()->delete();
            $user->delete();
        }

        $this->command->info('Creating 10 fresh investors...');
        
        // Create 10 investors
        $investors = [
            [
                'first_name' => 'John',
                'last_name' => 'Smith',
                'company_name' => 'TechVentures Capital',
                'job_title' => 'Managing Partner',
                'bio' => 'Experienced venture capitalist with over 15 years of experience in early-stage technology investments. Passionate about supporting innovative startups that solve real-world problems.',
                'investment_focus' => ['Artificial Intelligence', 'Machine Learning', 'SaaS'],
                'investment_stage' => ['Pre-seed', 'Seed'],
                'investment_range' => '$50K - $200K',
                'total_investments' => 25,
                'average_rating' => 4.8,
                'linkedin_profile' => 'https://linkedin.com/in/john-smith-vc',
                'website' => 'https://techventures.com'
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Williams',
                'company_name' => 'Innovation Partners',
                'job_title' => 'Investment Director',
                'bio' => 'Investment director with deep experience in fintech and healthcare investments. Believes in the power of technology to transform traditional industries.',
                'investment_focus' => ['Fintech', 'Healthcare', 'Biotech'],
                'investment_stage' => ['Seed', 'Series A'],
                'investment_range' => '$200K - $500K',
                'total_investments' => 18,
                'average_rating' => 4.6,
                'linkedin_profile' => 'https://linkedin.com/in/sarah-williams-investor',
                'website' => 'https://innovationpartners.com'
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Johnson',
                'company_name' => 'Future Fund',
                'job_title' => 'Venture Partner',
                'bio' => 'Venture partner focused on blockchain and cryptocurrency investments. Dedicated to supporting companies that are building the future of finance.',
                'investment_focus' => ['Blockchain', 'Cryptocurrency', 'DeFi'],
                'investment_stage' => ['Pre-seed', 'Seed', 'Series A'],
                'investment_range' => '$100K - $300K',
                'total_investments' => 22,
                'average_rating' => 4.7,
                'linkedin_profile' => 'https://linkedin.com/in/michael-johnson-blockchain',
                'website' => 'https://futurefund.com'
            ],
            [
                'first_name' => 'Emily',
                'last_name' => 'Davis',
                'company_name' => 'Startup Accelerator',
                'job_title' => 'Principal Investor',
                'bio' => 'Principal investor specializing in healthtech and edtech investments. Focus on companies with strong product-market fit and scalable business models.',
                'investment_focus' => ['HealthTech', 'EdTech', 'MedTech'],
                'investment_stage' => ['Accelerator', 'Pre-seed'],
                'investment_range' => '$25K - $100K',
                'total_investments' => 35,
                'average_rating' => 4.9,
                'linkedin_profile' => 'https://linkedin.com/in/emily-davis-principal',
                'website' => 'https://startupaccelerator.com'
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Brown',
                'company_name' => 'Growth Capital Fund',
                'job_title' => 'Investment Manager',
                'bio' => 'Investment manager with expertise in e-commerce and marketplace businesses. Passionate about identifying and nurturing the next generation of category-defining companies.',
                'investment_focus' => ['E-commerce', 'Marketplace', 'Retail Tech'],
                'investment_stage' => ['Series A', 'Series B'],
                'investment_range' => '$500K - $1M',
                'total_investments' => 15,
                'average_rating' => 4.5,
                'linkedin_profile' => 'https://linkedin.com/in/david-brown-growth',
                'website' => 'https://growthcapital.com'
            ],
            [
                'first_name' => 'Lisa',
                'last_name' => 'Wilson',
                'company_name' => 'Clean Energy Ventures',
                'job_title' => 'Managing Director',
                'bio' => 'Managing director focused on sustainable technology and clean energy investments. Committed to supporting companies that are building a better future through innovation.',
                'investment_focus' => ['Clean Energy', 'Sustainability', 'Climate Tech'],
                'investment_stage' => ['Seed', 'Series A', 'Series B'],
                'investment_range' => '$300K - $800K',
                'total_investments' => 20,
                'average_rating' => 4.8,
                'linkedin_profile' => 'https://linkedin.com/in/lisa-wilson-clean',
                'website' => 'https://cleanenergyventures.com'
            ],
            [
                'first_name' => 'Robert',
                'last_name' => 'Garcia',
                'company_name' => 'Gaming Ventures',
                'job_title' => 'Angel Investor',
                'bio' => 'Angel investor and former gaming executive with a track record of successful exits. Focus on backing exceptional founders with disruptive ideas in gaming and entertainment.',
                'investment_focus' => ['Gaming', 'Entertainment', 'VR/AR'],
                'investment_stage' => ['Pre-seed', 'Seed'],
                'investment_range' => '$10K - $50K',
                'total_investments' => 40,
                'average_rating' => 4.7,
                'linkedin_profile' => 'https://linkedin.com/in/robert-garcia-gaming',
                'website' => 'https://gamingventures.com'
            ],
            [
                'first_name' => 'Jennifer',
                'last_name' => 'Martinez',
                'company_name' => 'PropTech Capital',
                'job_title' => 'Investment Director',
                'bio' => 'Investment director with deep experience in real estate technology and construction tech. Believes in the power of technology to transform traditional real estate markets.',
                'investment_focus' => ['Real Estate', 'PropTech', 'Construction Tech'],
                'investment_stage' => ['Seed', 'Series A'],
                'investment_range' => '$200K - $600K',
                'total_investments' => 16,
                'average_rating' => 4.6,
                'linkedin_profile' => 'https://linkedin.com/in/jennifer-martinez-proptech',
                'website' => 'https://proptechcapital.com'
            ],
            [
                'first_name' => 'James',
                'last_name' => 'Anderson',
                'company_name' => 'Mobility Ventures',
                'job_title' => 'Venture Partner',
                'bio' => 'Venture partner specializing in transportation and mobility investments. Focus on companies revolutionizing how people and goods move around the world.',
                'investment_focus' => ['Transportation', 'Mobility', 'Logistics'],
                'investment_stage' => ['Series A', 'Series B'],
                'investment_range' => '$400K - $1M',
                'total_investments' => 12,
                'average_rating' => 4.9,
                'linkedin_profile' => 'https://linkedin.com/in/james-anderson-mobility',
                'website' => 'https://mobilityventures.com'
            ],
            [
                'first_name' => 'Maria',
                'last_name' => 'Taylor',
                'company_name' => 'FoodTech Angels',
                'job_title' => 'Angel Investor',
                'bio' => 'Angel investor network founder with a successful track record of food technology investments. Committed to providing not just capital but strategic guidance to portfolio companies.',
                'investment_focus' => ['Food Tech', 'AgTech', 'Restaurant Tech'],
                'investment_stage' => ['Pre-seed', 'Seed'],
                'investment_range' => '$25K - $75K',
                'total_investments' => 30,
                'average_rating' => 4.8,
                'linkedin_profile' => 'https://linkedin.com/in/maria-taylor-foodtech',
                'website' => 'https://foodtechangels.com'
            ]
        ];

        foreach ($investors as $investorData) {
            // Create user first
            $user = User::create([
                'name' => $investorData['first_name'] . ' ' . $investorData['last_name'],
                'email' => strtolower($investorData['first_name'] . '.' . $investorData['last_name'] . '@example.com'),
                'password' => bcrypt('password'),
                'user_type' => 'investor',
                'email_verified_at' => now(),
            ]);

            // Create investor profile
            Investor::create([
                'user_id' => $user->id,
                'first_name' => $investorData['first_name'],
                'last_name' => $investorData['last_name'],
                'company_name' => $investorData['company_name'],
                'job_title' => $investorData['job_title'],
                'bio' => $investorData['bio'],
                'profile_picture' => null,
                'linkedin_profile' => $investorData['linkedin_profile'],
                'website' => $investorData['website'],
                'investment_focus' => $investorData['investment_focus'],
                'investment_stage' => $investorData['investment_stage'],
                'previously_invested_in' => $investorData['investment_focus'],
                'is_verified' => true,
                'is_active' => true,
                'total_investments' => $investorData['total_investments'],
                'average_rating' => $investorData['average_rating'],
                'investment_range' => $investorData['investment_range'],
                'investment_preferences' => [
                    'minimum_investment' => 10000,
                    'maximum_investment' => 1000000,
                    'preferred_sectors' => $investorData['investment_focus'],
                    'investment_stages' => $investorData['investment_stage'],
                    'geographic_focus' => 'Global',
                    'team_size_preference' => '2-10',
                    'revenue_requirement' => 'Early revenue'
                ],
            ]);
        }

        $this->command->info('Creating 10 fresh mentors...');
        
        // Create 10 mentors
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

        $this->command->info('✅ Successfully created 10 investors and 10 mentors!');
        $this->command->info('📊 Total investors: ' . Investor::count());
        $this->command->info('👥 Total mentors: ' . Mentor::count());
    }
}
