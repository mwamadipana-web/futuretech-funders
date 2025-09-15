<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Investor>
 */
class InvestorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $investmentFocuses = [
            ['Technology', 'SaaS', 'AI/ML'],
            ['Healthcare', 'Biotech', 'MedTech'],
            ['Fintech', 'Blockchain', 'Payments'],
            ['E-commerce', 'Retail Tech', 'Marketplace'],
            ['EdTech', 'Online Learning', 'Skills Development'],
            ['Clean Energy', 'Sustainability', 'Climate Tech'],
            ['Gaming', 'Entertainment', 'VR/AR'],
            ['Real Estate', 'PropTech', 'Construction Tech'],
            ['Transportation', 'Mobility', 'Logistics'],
            ['Food Tech', 'AgTech', 'Restaurant Tech']
        ];

        $investmentStages = [
            ['Pre-seed', 'Seed'],
            ['Seed', 'Series A'],
            ['Series A', 'Series B'],
            ['Series B', 'Series C'],
            ['Pre-seed', 'Seed', 'Series A'],
            ['Seed', 'Series A', 'Series B']
        ];

        $investmentRanges = [
            ['$10K - $50K', 'Early stage support'],
            ['$50K - $200K', 'Seed funding'],
            ['$200K - $500K', 'Series A support'],
            ['$500K - $1M', 'Growth funding'],
            ['$1M - $5M', 'Scale funding'],
            ['$5M+', 'Major investments']
        ];

        $previouslyInvestedIn = [
            ['Tech startups', 'SaaS companies'],
            ['Healthcare innovations', 'Biotech firms'],
            ['Fintech solutions', 'Payment platforms'],
            ['E-commerce platforms', 'Marketplaces'],
            ['EdTech companies', 'Learning platforms'],
            ['Clean energy startups', 'Sustainability tech'],
            ['Gaming companies', 'Entertainment tech'],
            ['Real estate tech', 'PropTech solutions'],
            ['Mobility startups', 'Transportation tech'],
            ['Food tech companies', 'AgTech innovations']
        ];

        $selectedFocus = $this->faker->randomElement($investmentFocuses);
        $selectedStages = $this->faker->randomElement($investmentStages);
        $selectedRange = $this->faker->randomElement($investmentRanges);
        $selectedPrevious = $this->faker->randomElement($previouslyInvestedIn);

        return [
            'user_id' => \App\Models\User::factory(),
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'company_name' => $this->faker->randomElement([
                'Tech Ventures Capital', 'Innovation Fund', 'Future Growth Partners',
                'Startup Accelerator Fund', 'Digital Ventures', 'Emerging Tech Capital',
                'Growth Investment Group', 'Tech Angels Network', 'Innovation Capital Partners',
                'Future Fund Ventures', 'Startup Capital Group', 'Tech Investment Partners',
                'Innovation Ventures', 'Growth Capital Fund', 'Tech Angels Collective'
            ]),
            'job_title' => $this->faker->randomElement([
                'Managing Partner', 'Investment Director', 'Venture Partner',
                'Angel Investor', 'Investment Manager', 'Principal Investor',
                'Partner', 'Investment Associate', 'Venture Capitalist',
                'Investment Advisor', 'Portfolio Manager', 'Investment Analyst'
            ]),
            'bio' => $this->generateInvestorBio(),
            'profile_picture' => null, // We'll use default images
            'linkedin_profile' => 'https://www.linkedin.com/in/' . strtolower($this->faker->firstName . '-' . $this->faker->lastName . '-' . $this->faker->randomNumber(3)),
            'website' => $this->faker->boolean(80) ? $this->faker->url : null,
            'investment_focus' => $selectedFocus,
            'investment_stage' => $selectedStages,
            'previously_invested_in' => $selectedPrevious,
            'is_verified' => $this->faker->boolean(90),
            'is_active' => true,
            'total_investments' => $this->faker->numberBetween(5, 50),
            'average_rating' => $this->faker->randomFloat(1, 4.0, 5.0),
            'investment_range' => $selectedRange[0],
            'investment_preferences' => [
                'minimum_investment' => $this->faker->numberBetween(10000, 100000),
                'maximum_investment' => $this->faker->numberBetween(100000, 1000000),
                'preferred_sectors' => $selectedFocus,
                'investment_stages' => $selectedStages,
                'geographic_focus' => $this->faker->randomElement(['Global', 'North America', 'Europe', 'Asia', 'Local']),
                'team_size_preference' => $this->faker->randomElement(['2-5', '5-10', '10-20', '20+']),
                'revenue_requirement' => $this->faker->randomElement(['Pre-revenue', 'Early revenue', 'Growing revenue', 'Established revenue'])
            ],
        ];
    }

    private function generateInvestorBio(): string
    {
        $bios = [
            "Experienced venture capitalist with over 15 years of experience in early-stage technology investments. Passionate about supporting innovative startups that solve real-world problems and have the potential to scale globally.",
            "Angel investor and former tech executive with a track record of successful exits. Focus on backing exceptional founders with disruptive ideas in emerging markets and cutting-edge technologies.",
            "Managing partner at a leading venture capital firm specializing in Series A and B investments. Committed to building long-term partnerships with founders and helping them navigate growth challenges.",
            "Seasoned investor with expertise in fintech and healthcare investments. Believes in the power of technology to transform traditional industries and create sustainable value for all stakeholders.",
            "Venture partner focused on sustainable technology and clean energy investments. Dedicated to supporting companies that are building a better future through innovation and responsible growth.",
            "Investment director with deep experience in consumer technology and marketplace businesses. Passionate about identifying and nurturing the next generation of category-defining companies.",
            "Angel investor network founder with a successful track record of early-stage investments. Committed to providing not just capital but strategic guidance and valuable connections to portfolio companies.",
            "Principal investor specializing in B2B SaaS and enterprise software. Focus on companies with strong product-market fit and scalable business models in high-growth markets."
        ];

        return $this->faker->randomElement($bios);
    }
}
