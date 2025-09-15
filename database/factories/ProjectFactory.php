<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Technology' => ['AI/ML', 'Blockchain', 'Cloud Computing', 'Cybersecurity', 'IoT', 'Mobile Apps', 'Web Development'],
            'Healthcare' => ['Digital Health', 'Medical Devices', 'Telemedicine', 'Health Analytics', 'Mental Health', 'Preventive Care'],
            'Finance' => ['Fintech', 'Cryptocurrency', 'Payment Solutions', 'Investment Platforms', 'Insurance Tech', 'RegTech'],
            'Education' => ['Edtech', 'Online Learning', 'Skills Development', 'Corporate Training', 'Language Learning', 'STEM Education'],
            'Environment' => ['Clean Energy', 'Waste Management', 'Carbon Capture', 'Sustainable Agriculture', 'Water Conservation', 'Green Building'],
            'Energy' => ['Solar Power', 'Wind Energy', 'Battery Storage', 'Smart Grid', 'Hydrogen Fuel', 'Nuclear Fusion'],
            'Transportation' => ['Electric Vehicles', 'Autonomous Driving', 'Smart Cities', 'Public Transit', 'Logistics', 'Aviation'],
            'Manufacturing' => ['Industry 4.0', '3D Printing', 'Robotics', 'Supply Chain', 'Quality Control', 'Smart Factory'],
        ];

        $category = $this->faker->randomElement(array_keys($categories));
        $subcategory = $this->faker->randomElement($categories[$category]);

        $technologyStack = $this->faker->randomElements([
            'Frontend Development', 'Backend Development', 'Mobile Development', 'AI/ML', 'Blockchain', 'Cloud Computing',
            'DevOps', 'Cybersecurity', 'Data Science', 'IoT', 'AR/VR', 'Quantum Computing', 'Edge Computing', '5G/6G'
        ], $this->faker->numberBetween(2, 6));

        $developmentStage = $this->faker->randomElements([
            'Idea/Concept', 'Research & Development', 'Prototype', 'MVP', 'Beta Testing', 'Market Launch', 'Growth & Scaling'
        ], $this->faker->numberBetween(1, 3));

        $fundingStage = $this->faker->randomElements([
            'Pre-seed', 'Seed', 'Series A', 'Series B', 'Series C', 'Series D', 'Growth', 'IPO'
        ], $this->faker->numberBetween(1, 2));

        $industryStandards = $this->faker->randomElements([
            'ISO 9001', 'ISO 27001', 'ISO 14001', 'ISO 45001', 'GDPR', 'SOC 2', 'HIPAA', 'PCI DSS', 'FDA Approval', 'CE Marking'
        ], $this->faker->numberBetween(0, 4));

        $certifications = $this->faker->randomElements([
            'AWS Certified', 'Microsoft Certified', 'Google Cloud Certified', 'CISSP', 'PMP', 'Scrum Master', 'Six Sigma', 'LEED'
        ], $this->faker->numberBetween(0, 3));

        $securityCompliance = $this->faker->randomElements([
            'SOC 2 Type II', 'ISO 27001', 'NIST Framework', 'GDPR Compliance', 'CCPA Compliance', 'HIPAA Compliance', 'PCI DSS', 'FedRAMP'
        ], $this->faker->numberBetween(0, 3));

        $dataPrivacy = $this->faker->randomElements([
            'Data Encryption', 'Access Controls', 'Audit Logging', 'Data Minimization', 'Consent Management', 'Right to be Forgotten', 'Data Portability', 'Privacy by Design'
        ], $this->faker->numberBetween(0, 4));

        $riskFactors = $this->faker->randomElements([
            'Market Risk', 'Technology Risk', 'Financial Risk', 'Regulatory Risk', 'Competition Risk', 'Team Risk', 'Execution Risk', 'Timing Risk'
        ], $this->faker->numberBetween(2, 5));

        $successMetrics = $this->faker->randomElements([
            'Revenue Growth', 'User Acquisition', 'Customer Retention', 'Market Share', 'Profitability', 'User Engagement', 'Product Adoption', 'Team Growth'
        ], $this->faker->numberBetween(2, 5));

        $milestones = $this->faker->randomElements([
            'MVP Development', 'Beta Launch', 'First Customer', 'Market Validation', 'Team Expansion', 'Series A Funding', 'International Expansion', 'IPO Preparation'
        ], $this->faker->numberBetween(2, 5));

        $tags = $this->faker->randomElements([
            'AI/ML', 'Blockchain', 'Cloud', 'Mobile', 'Web', 'IoT', 'Cybersecurity', 'Data Science', 'Fintech', 'Healthtech', 'Edtech', 'Clean Energy', 'Sustainability', 'Social Impact'
        ], $this->faker->numberBetween(2, 6));

        $fundingAmountNeeded = $this->faker->randomFloat(2, 10000, 10000000);
        $fundingAmountRaised = $this->faker->randomFloat(2, 0, $fundingAmountNeeded * 0.8);

        return [
            'title' => $this->faker->unique()->sentence(3, 6),
            'short_description' => $this->faker->sentence(10, 20),
            'description' => $this->faker->paragraphs(3, true),
            'problem_statement' => $this->faker->paragraph(3),
            'solution_overview' => $this->faker->paragraph(3),
            'target_market' => $this->faker->paragraph(2),
            'business_model' => $this->faker->paragraph(2),
            'revenue_model' => $this->faker->paragraph(2),
            'competitive_advantage' => $this->faker->paragraph(2),
            
            'technology_stack' => $technologyStack,
            'development_stage' => $developmentStage,
            'funding_stage' => $fundingStage,
            
            'funding_amount_needed' => $fundingAmountNeeded,
            'funding_amount_raised' => $fundingAmountRaised,
            'equity_offered' => $this->faker->randomFloat(2, 5, 25),
            'expected_roi' => $this->faker->randomFloat(2, 20, 500),
            'timeline' => $this->faker->numberBetween(6, 36),
            'team_size' => $this->faker->numberBetween(2, 50),
            'founder_experience' => $this->faker->numberBetween(1, 20),
            
            'intellectual_property' => $this->faker->paragraph(2),
            'regulatory_compliance' => $this->faker->paragraph(2),
            'market_size' => $this->faker->randomFloat(2, 1000000, 1000000000),
            'growth_potential' => $this->faker->randomFloat(2, 50, 300),
            'exit_strategy' => $this->faker->paragraph(2),
            'legal_structure' => $this->faker->paragraph(2),
            'tax_considerations' => $this->faker->paragraph(2),
            
            'risk_factors' => $riskFactors,
            'success_metrics' => $successMetrics,
            'milestones' => $milestones,
            
            'international_expansion' => $this->faker->paragraph(2),
            'sustainability_focus' => $this->faker->paragraph(2),
            'social_impact' => $this->faker->paragraph(2),
            'quality_assurance' => $this->faker->paragraph(2),
            'environmental_impact' => $this->faker->paragraph(2),
            'industry_standards' => $industryStandards,
            'certifications' => $certifications,
            'security_compliance' => $securityCompliance,
            'data_privacy' => $dataPrivacy,
            
            'status' => $this->faker->randomElement(['draft', 'pending', 'active', 'funded', 'completed']),
            'featured' => $this->faker->boolean(20),
            'priority_level' => $this->faker->randomElement(['low', 'medium', 'high', 'critical']),
            'category' => $category,
            'subcategory' => $subcategory,
            'tags' => $tags,
            
            'location' => $this->faker->city . ', ' . $this->faker->country,
            'timezone' => $this->faker->randomElement(['UTC-8', 'UTC-5', 'UTC+0', 'UTC+1', 'UTC+5:30', 'UTC+8']),
            'language_requirements' => $this->faker->randomElement(['English', 'English, Spanish', 'English, French', 'English, German', 'English, Chinese', 'English, Japanese']),
            'cultural_considerations' => $this->faker->paragraph(2),
            'legal_jurisdiction' => $this->faker->randomElement(['United States', 'European Union', 'United Kingdom', 'Canada', 'Australia', 'Singapore', 'Japan']),
            'currency' => $this->faker->randomElement(['USD', 'EUR', 'GBP', 'CAD', 'AUD', 'SGD', 'JPY']),
            
            'user_id' => \App\Models\User::factory(),
            'mentor_id' => \App\Models\Mentor::factory(),
            'investor_id' => \App\Models\Investor::factory(),
            'student_id' => \App\Models\Student::factory(),
            
            'approved' => $this->faker->boolean(80),
            'approved_at' => $this->faker->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'approved_by' => \App\Models\User::factory(),
            'rejection_reason' => $this->faker->optional(0.2)->paragraph(1),
            'published_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
            'archived_at' => $this->faker->optional(0.1)->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * Indicate that the project is approved.
     */
    public function approved()
    {
        return $this->state(function (array $attributes) {
            return [
                'approved' => true,
                'approved_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
                'status' => $this->faker->randomElement(['active', 'funded', 'completed']),
            ];
        });
    }

    /**
     * Indicate that the project is featured.
     */
    public function featured()
    {
        return $this->state(function (array $attributes) {
            return [
                'featured' => true,
                'approved' => true,
                'status' => 'active',
            ];
        });
    }

    /**
     * Indicate that the project is in active status.
     */
    public function active()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'active',
                'approved' => true,
            ];
        });
    }

    /**
     * Indicate that the project is funded.
     */
    public function funded()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'funded',
                'approved' => true,
                'funding_amount_raised' => $this->faker->randomFloat(2, $attributes['funding_amount_needed'] * 0.8, $attributes['funding_amount_needed'] * 1.2),
            ];
        });
    }
}

