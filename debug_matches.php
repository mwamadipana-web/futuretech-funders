<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\UserMatch;

echo "Debugging matches for user ID 1...\n";

$user = User::find(1);
echo "Current user: {$user->name} (ID: {$user->id})\n";

// Get manual matches from database (same logic as controller)
$manualMatches = UserMatch::where(function($query) use ($user) {
    $query->where('user1_id', $user->id)
          ->orWhere('user2_id', $user->id);
})
->with(['user1', 'user2'])
->orderBy('match_score', 'desc')
->orderBy('created_at', 'desc')
->limit(5)
->get();

echo "Raw matches found: " . $manualMatches->count() . "\n";

$processedMatches = $manualMatches->map(function($match) use ($user) {
    echo "Processing match ID: {$match->id}\n";
    echo "  User1 ID: {$match->user1_id}, User2 ID: {$match->user2_id}\n";
    
    $otherUser = $match->getOtherUser($user);
    
    if (!$otherUser) {
        echo "  ERROR: getOtherUser returned null!\n";
        return null;
    }
    
    echo "  Other user: {$otherUser->name} (ID: {$otherUser->id})\n";
    
    $result = [
        'id' => $otherUser->id,
        'name' => $otherUser->name,
        'user_type' => $otherUser->user_type,
        'compatibility_score' => $match->match_score * 100,
        'profile_picture' => null,
        'title' => null,
        'company_name' => null,
        'created_at' => $match->created_at,
        'user' => $otherUser,
        'profile' => null,
        'type' => $match->match_type,
        'score' => $match->match_score * 100
    ];
    
    echo "  Processed result: " . json_encode($result) . "\n";
    return $result;
})->filter();

echo "Processed matches: " . $processedMatches->count() . "\n";

foreach ($processedMatches as $match) {
    echo "Final match: {$match['name']} - {$match['compatibility_score']}%\n";
}

echo "Done!\n";
