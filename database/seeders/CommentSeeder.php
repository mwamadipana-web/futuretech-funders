<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Project;
use App\Models\User;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first project and user for sample comments
        $project = Project::first();
        $user = User::first();
        
        if (!$project || !$user) {
            return; // Skip if no projects or users exist
        }
        
        // Create sample comments
        $comment1 = Comment::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'content' => 'This is a very promising project with strong technical foundations. The problem-solution fit is clear and the market opportunity is significant. I\'m particularly impressed with the team\'s approach to user validation.',
            'role' => 'Angel Investor',
            'company' => 'Tech Ventures Capital',
            'is_approved' => true,
        ]);
        
        $comment2 = Comment::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'content' => 'Excellent technical implementation and clear roadmap. The scalability considerations are well thought out. Would love to see more details on the competitive analysis and pricing strategy.',
            'role' => 'Tech Mentor',
            'company' => 'Innovation Lab',
            'is_approved' => true,
        ]);
        
        $comment3 = Comment::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'content' => 'Great potential for market disruption. The business model is sound and the team has done thorough research. Looking forward to seeing the prototype demonstration and user testing results.',
            'role' => 'Industry Expert',
            'company' => 'FutureTech Institute',
            'is_approved' => true,
        ]);
        
        // Create a reply to the first comment
        Comment::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'content' => 'I completely agree with your assessment. The user validation approach is indeed impressive and shows mature thinking.',
            'role' => 'Startup Advisor',
            'company' => 'Growth Partners',
            'parent_id' => $comment1->id,
            'is_approved' => true,
        ]);
        
        $this->command->info('Sample comments created successfully!');
    }
}
