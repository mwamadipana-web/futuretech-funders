<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mentor>
 */
class MentorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'company_name' => $this->faker->company,
            'job_title' => $this->faker->jobTitle,
            'bio' => $this->faker->paragraph,
            'profile_picture' => $this->faker->imageUrl(),
            'linkedin_profile' => 'https://www.linkedin.com/in/' . $this->faker->userName,
            'website' => $this->faker->url,
            'areas_of_expertise' => json_encode($this->faker->words(3)),
            'industry_experience' => json_encode($this->faker->words(2)),
            'years_of_experience' => $this->faker->numberBetween(5, 20),
            'availability' => $this->faker->randomElement(['1-2 hours per week', '2-4 hours per week', 'Flexible']),
        ];
    }
}
