<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rating;
use App\Models\Project;
use App\Models\User;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first project and user for sample ratings
        $project = Project::first();
        $user = User::first();
        
        if (!$project || !$user) {
            return; // Skip if no projects or users exist
        }
        
        // Create sample ratings
        Rating::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'innovation' => 8.5,
            'technical_feasibility' => 8.0,
            'market_potential' => 7.8,
            'team_capability' => 8.5,
            'funding_readiness' => 9.0,
            'overall_impact' => 8.2,
            'overall_rating' => 8.3,
            'review_comment' => 'Excellent project with strong technical foundations and clear market potential.',
            'is_approved' => true,
        ]);
        
        // Create another rating from a different user (if available)
        $secondUser = User::where('id', '!=', $user->id)->first();
        if ($secondUser) {
            Rating::create([
                'project_id' => $project->id,
                'user_id' => $secondUser->id,
                'innovation' => 9.0,
                'technical_feasibility' => 8.5,
                'market_potential' => 8.2,
                'team_capability' => 8.8,
                'funding_readiness' => 8.7,
                'overall_impact' => 8.5,
                'overall_rating' => 8.6,
                'review_comment' => 'Very innovative approach with solid business model. Great potential for success.',
                'is_approved' => true,
            ]);
        }
        
        $this->command->info('Sample ratings created successfully!');
    }
}
