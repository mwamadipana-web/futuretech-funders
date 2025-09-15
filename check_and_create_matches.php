<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\UserMatch;

echo "Checking matches for user ID 1...\n";

// Check current user
$user = User::find(1);
if (!$user) {
    echo "User ID 1 not found!\n";
    exit;
}

echo "Current user: {$user->name} (ID: {$user->id})\n";

// Check existing matches
$matches = UserMatch::where('user1_id', 1)->orWhere('user2_id', 1)->get();
echo "Existing matches: " . $matches->count() . "\n";

if ($matches->count() > 0) {
    foreach ($matches as $match) {
        echo "Match ID: {$match->id}, User1: {$match->user1_id}, User2: {$match->user2_id}, Score: {$match->match_score}\n";
    }
} else {
    echo "No matches found. Creating some matches...\n";
    
    // Get some other users to create matches with
    $otherUsers = User::where('id', '!=', 1)->limit(5)->get();
    
    if ($otherUsers->count() > 0) {
        foreach ($otherUsers as $otherUser) {
            $match = UserMatch::create([
                'user1_id' => 1,
                'user2_id' => $otherUser->id,
                'match_score' => rand(75, 95) / 100, // Random score between 0.75 and 0.95
                'match_reasons' => ['High compatibility', 'Similar interests', 'Good fit'],
                'match_type' => 'algorithm',
                'is_mutual' => false,
                'user1_liked' => false,
                'user2_liked' => false,
                'is_active' => true,
                'last_interaction_at' => now()
            ]);
            
            echo "Created match with {$otherUser->name} (ID: {$otherUser->id}) - Score: " . ($match->match_score * 100) . "%\n";
        }
    } else {
        echo "No other users found to create matches with!\n";
    }
}

echo "Done!\n";
