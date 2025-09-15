<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\UserMatch;

class MLMatchmakingService
{
    private $mlApiUrl;
    private $timeout;

    public function __construct()
    {
        $this->mlApiUrl = config('services.ml_matchmaking.url', 'http://localhost:5000');
        $this->timeout = config('services.ml_matchmaking.timeout', 30);
    }

    /**
     * Get matches for a user using ML
     */
    public function getMatches(User $user, int $limit = 10): array
    {
        try {
            Log::info('MLMatchmakingService: Getting matches for user ' . $user->id . ' with limit ' . $limit);
            Log::info('MLMatchmakingService: Using URL ' . $this->mlApiUrl);
            
            // Call Python ML service
            $response = Http::timeout($this->timeout)
                ->get("{$this->mlApiUrl}/matches/{$user->id}", [
                    'limit' => $limit
                ]);

            Log::info('MLMatchmakingService: Response status ' . $response->status());
            Log::info('MLMatchmakingService: Response body ' . $response->body());

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['status'] === 'success') {
                    Log::info('MLMatchmakingService: Successfully got ' . count($data['matches']) . ' matches');
                    return $this->formatMatchesForLaravel($data['matches'], $user);
                }
            }

            Log::warning('ML service returned unsuccessful response', [
                'user_id' => $user->id,
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            // ML service failed - return empty array (traditional algorithm disabled)
            Log::warning('ML service failed, returning empty matches', [
                'user_id' => $user->id,
                'error' => 'ML service unavailable'
            ]);
            return [];

        } catch (\Exception $e) {
            Log::error('ML matchmaking service error', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);

            // ML service error - return empty array (traditional algorithm disabled)
            Log::error('ML service error, returning empty matches', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    /**
     * Predict match score between two users
     */
    public function predictMatchScore(User $user1, User $user2): float
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->mlApiUrl}/predict", [
                    'user1_id' => $user1->id,
                    'user2_id' => $user2->id
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['status'] === 'success') {
                    return (float) $data['match_score'];
                }
            }

            // Fallback to simple calculation
            return $this->calculateSimpleScore($user1, $user2);

        } catch (\Exception $e) {
            Log::error('ML prediction error', [
                'user1_id' => $user1->id,
                'user2_id' => $user2->id,
                'error' => $e->getMessage()
            ]);

            return $this->calculateSimpleScore($user1, $user2);
        }
    }

    /**
     * Train the ML model
     */
    public function trainModel(): bool
    {
        try {
            $response = Http::timeout(120) // Longer timeout for training
                ->post("{$this->mlApiUrl}/train");

            if ($response->successful()) {
                $data = $response->json();
                return $data['status'] === 'success' && $data['is_trained'];
            }

            return false;

        } catch (\Exception $e) {
            Log::error('ML model training error', [
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    /**
     * Get ML service health status
     */
    public function getHealthStatus(): array
    {
        try {
            $response = Http::timeout(5)
                ->get("{$this->mlApiUrl}/health");

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 'unhealthy',
                'ml_model_trained' => false,
                'error' => 'Service unavailable'
            ];

        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'ml_model_trained' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get ML service statistics
     */
    public function getStatistics(): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->mlApiUrl}/stats");

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['status'] === 'success') {
                    return $data['stats'];
                }
            }

            return [];

        } catch (\Exception $e) {
            Log::error('ML statistics error', [
                'error' => $e->getMessage()
            ]);

            return [];
        }
    }

    /**
     * Format ML matches for Laravel consumption
     */
    private function formatMatchesForLaravel(array $mlMatches, User $user): array
    {
        $matches = [];
        Log::info('Formatting ' . count($mlMatches) . ' ML matches for user ' . $user->id);

        foreach ($mlMatches as $index => $mlMatch) {
            Log::info('Processing match ' . $index . ': user_id=' . $mlMatch['user_id']);
            
            $otherUser = User::find($mlMatch['user_id']);
            
            if (!$otherUser) {
                Log::warning('User not found: ' . $mlMatch['user_id']);
                continue;
            }

            try {
                $profile = $this->getUserProfile($otherUser);
                
                $matches[] = [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'user_type' => $otherUser->user_type,
                    'compatibility_score' => $mlMatch['score'],
                    'profile_picture' => $profile ? $profile->profile_picture : null,
                    'title' => $profile ? ($profile->job_title ?? $profile->field_of_study ?? null) : null,
                    'company_name' => $profile ? ($profile->company_name ?? null) : null,
                    'created_at' => now(),
                    'user' => $otherUser,
                    'profile' => $profile,
                    'type' => $this->determineMatchType($user, $otherUser),
                    'score' => $mlMatch['score'],
                    'reasons' => $this->generateMatchReasons($user, $otherUser, $mlMatch['score']),
                    'ml_generated' => true
                ];
                Log::info('Successfully processed match ' . $index);
            } catch (\Exception $e) {
                Log::error('Error processing match ' . $index . ': ' . $e->getMessage());
                throw $e;
            }
        }

        return $matches;
    }

    /**
     * Get user profile data
     */
    private function getUserProfile(User $user): ?object
    {
        Log::info('Getting profile for user ' . $user->id . ' of type ' . $user->user_type);
        
        switch ($user->user_type) {
            case 'student':
                $profile = $user->student;
                Log::info('Student profile: ' . ($profile ? 'found' : 'null'));
                return $profile;
            case 'mentor':
                $profile = $user->mentor;
                Log::info('Mentor profile: ' . ($profile ? 'found' : 'null'));
                return $profile;
            case 'investor':
                $profile = $user->investor;
                Log::info('Investor profile: ' . ($profile ? 'found' : 'null'));
                return $profile;
            default:
                Log::info('Unknown user type: ' . $user->user_type);
                return null;
        }
    }

    /**
     * Determine match type between two users
     */
    private function determineMatchType(User $user1, User $user2): string
    {
        $types = [$user1->user_type, $user2->user_type];
        sort($types);
        
        return implode('-', $types);
    }

    /**
     * Generate match reasons based on ML score
     */
    private function generateMatchReasons(User $user1, User $user2, float $score): array
    {
        $reasons = [];

        if ($score > 0.8) {
            $reasons[] = 'Excellent compatibility match';
        } elseif ($score > 0.6) {
            $reasons[] = 'High compatibility match';
        } elseif ($score > 0.4) {
            $reasons[] = 'Good compatibility match';
        } else {
            $reasons[] = 'Moderate compatibility match';
        }

        // Add specific reasons based on user types
        if ($user1->user_type === 'student' && $user2->user_type === 'mentor') {
            $reasons[] = 'Skills and expertise alignment';
        } elseif ($user1->user_type === 'student' && $user2->user_type === 'investor') {
            $reasons[] = 'Project and investment focus match';
        } elseif ($user1->user_type === 'mentor' && $user2->user_type === 'investor') {
            $reasons[] = 'Industry expertise and investment focus alignment';
        }

        return $reasons;
    }

    /**
     * Fallback matching when ML service is unavailable
     */
    private function getFallbackMatches(User $user, int $limit): array
    {
        // Use the original algorithmic approach as fallback
        $originalService = new AIMatchmakingService();
        return $originalService->getMatches($user, $limit);
    }

    /**
     * Simple score calculation for fallback
     */
    private function calculateSimpleScore(User $user1, User $user2): float
    {
        // Basic compatibility based on user types
        $compatibility = [
            'student-mentor' => 0.8,
            'student-investor' => 0.7,
            'mentor-investor' => 0.6,
        ];

        $types = [$user1->user_type, $user2->user_type];
        sort($types);
        $typeKey = implode('-', $types);

        return $compatibility[$typeKey] ?? 0.3;
    }
}
