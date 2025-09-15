<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Investor;
use App\Models\User;

class InvestorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 investors with enhanced data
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
                'previously_invested_in' => $investorData['investment_focus'], // Using same as focus for simplicity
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

        $this->command->info('10 investors created successfully!');
    }
}
