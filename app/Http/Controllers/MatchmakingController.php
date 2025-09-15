<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserMatch;
use App\Models\UserPreference;
use App\Services\AIMatchmakingService;
use App\Services\MLMatchmakingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MatchmakingController extends Controller
{
    protected $matchmakingService;
    protected $mlMatchmakingService;

    public function __construct(AIMatchmakingService $matchmakingService, MLMatchmakingService $mlMatchmakingService)
    {
        $this->matchmakingService = $matchmakingService;
        $this->mlMatchmakingService = $mlMatchmakingService;
    }

    /**
     * Show the matchmaking dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Debug: Log the current user
        \Log::info('Matchmaking index - Current user: ' . $user->id . ' (' . $user->email . ')');
        
        $matches = $this->getMatches($user, 20);
        $statistics = $this->getMLStatistics($user);
        $preferences = $user->getPreferences();

        // Debug: Log the results
        \Log::info('Matchmaking results - Matches: ' . count($matches) . ', Statistics: ' . json_encode($statistics));

        return view('matchmaking.index', compact('matches', 'statistics', 'preferences'));
    }

    /**
     * Get AI-powered matches for the current user
     */
    public function getMatches(User $user = null, int $limit = 10): array
    {
        $user = $user ?? Auth::user();
        
        try {
            // Use ML service only (traditional algorithm disabled for testing)
            $mlMatches = $this->mlMatchmakingService->getMatches($user, $limit);
            
            if (!empty($mlMatches)) {
                // Store ML matches in database
                $this->storeNewMatches($mlMatches, $user);
                return $mlMatches;
            }
            
            // If ML service fails, return empty array instead of fallback
            Log::warning('ML service returned no matches', [
                'user_id' => $user->id,
                'user_type' => $user->user_type
            ]);
            
            return [];
        } catch (\Exception $e) {
            Log::error('Error getting ML matches: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get matches via API
     */
    public function apiGetMatches(Request $request)
    {
        $user = Auth::user();
        $limit = $request->get('limit', 10);
        $type = $request->get('type', 'all'); // all, mutual, new

        try {
            $matches = $this->getMatches($user, $limit);
            
            // Filter by type
            if ($type === 'mutual') {
                $matches = array_filter($matches, fn($match) => $match['is_mutual'] ?? false);
            } elseif ($type === 'new') {
                $matches = array_filter($matches, fn($match) => !($match['user_liked'] ?? false));
            }

            return response()->json([
                'success' => true,
                'matches' => array_values($matches),
                'count' => count($matches)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get matches',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Like a match
     */
    public function likeMatch(Request $request)
    {
        $user = Auth::user();
        $matchId = $request->get('match_id');
        $targetUserId = $request->get('user_id');

        try {
            if ($matchId) {
                // Like existing match
                $match = UserMatch::findOrFail($matchId);
                $success = $match->like($user);
            } else {
                // Create new match and like it
                $targetUser = User::findOrFail($targetUserId);
                $match = $this->createMatch($user, $targetUser);
                $success = $match ? $match->like($user) : false;
            }

            if ($success) {
                $match->refresh();
                return response()->json([
                    'success' => true,
                    'message' => 'Match liked successfully',
                    'is_mutual' => $match->is_mutual,
                    'match' => $this->formatMatchForApi($match, $user)
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to like match'
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error liking match',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Unlike a match
     */
    public function unlikeMatch(Request $request)
    {
        $user = Auth::user();
        $matchId = $request->get('match_id');

        try {
            $match = UserMatch::findOrFail($matchId);
            $success = $match->unlike($user);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'Match unliked successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to unlike match'
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error unliking match',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Block a user
     */
    public function blockUser(Request $request)
    {
        $user = Auth::user();
        $targetUserId = $request->get('user_id');

        try {
            $targetUser = User::findOrFail($targetUserId);
            $preferences = $user->getPreferences();
            $success = $preferences->blockUser($targetUser);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'User blocked successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to block user'
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error blocking user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user preferences
     */
    public function updatePreferences(Request $request)
    {
        $user = Auth::user();
        $preferences = $request->all();

        try {
            $userPreferences = UserPreference::createOrUpdateForUser($user, $preferences);
            
            return response()->json([
                'success' => true,
                'message' => 'Preferences updated successfully',
                'preferences' => $userPreferences
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating preferences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get match statistics
     */
    public function getStatistics()
    {
        $user = Auth::user();
        
        try {
            $statistics = $this->getMLStatistics($user);
            
            return response()->json([
                'success' => true,
                'statistics' => $statistics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error getting statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refresh matches (recalculate AI matches)
     */
    public function refreshMatches()
    {
        $user = Auth::user();
        
        try {
            // Get fresh AI matches
            $aiMatches = $this->matchmakingService->getMatches($user, 50);
            
            // Store new matches
            $this->storeNewMatches($aiMatches, $user);
            
            return response()->json([
                'success' => true,
                'message' => 'Matches refreshed successfully',
                'count' => count($aiMatches)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error refreshing matches',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Merge AI matches with existing database matches
     */
    private function mergeMatches(array $aiMatches, $existingMatches, User $user): array
    {
        $merged = [];
        $existingUserIds = [];

        // Add existing matches
        foreach ($existingMatches as $match) {
            $otherUser = $match->getOtherUser($user);
            if ($otherUser) {
                $merged[] = $this->formatMatchForApi($match, $user);
                $existingUserIds[] = $otherUser->id;
            }
        }

        // Add new AI matches that aren't already in database
        foreach ($aiMatches as $aiMatch) {
            if (!in_array($aiMatch['user']->id, $existingUserIds)) {
                $merged[] = [
                    'id' => null,
                    'user' => $aiMatch['user'],
                    'profile' => $aiMatch['profile'],
                    'type' => $aiMatch['type'],
                    'score' => $aiMatch['score'],
                    'reasons' => $aiMatch['reasons'],
                    'is_mutual' => false,
                    'user_liked' => false,
                    'is_new' => true
                ];
            }
        }

        return $merged;
    }

    /**
     * Store new AI matches in database
     */
    private function storeNewMatches(array $aiMatches, User $user): void
    {
        foreach ($aiMatches as $aiMatch) {
            $targetUser = $aiMatch['user'];
            
            // Check if match already exists
            $existingMatch = UserMatch::where(function ($query) use ($user, $targetUser) {
                $query->where('user1_id', $user->id)->where('user2_id', $targetUser->id)
                      ->orWhere('user1_id', $targetUser->id)->where('user2_id', $user->id);
            })->first();

            if (!$existingMatch) {
                $this->createMatch($user, $targetUser, $aiMatch);
            }
        }
    }

    /**
     * Create a new match
     */
    private function createMatch(User $user1, User $user2, array $aiMatch = null): ?UserMatch
    {
        try {
            $matchType = $this->determineMatchType($user1, $user2);
            $score = $aiMatch['score'] ?? 0.5;
            $reasons = $aiMatch['reasons'] ?? [];

            return UserMatch::create([
                'user1_id' => $user1->id,
                'user2_id' => $user2->id,
                'match_score' => $score,
                'match_reasons' => $reasons,
                'match_type' => $matchType,
                'is_active' => true
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating match: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Determine match type based on user types
     */
    private function determineMatchType(User $user1, User $user2): string
    {
        $types = [$user1->user_type, $user2->user_type];
        sort($types);
        return implode('-', $types);
    }

    /**
     * Format match for API response
     */
    private function formatMatchForApi(UserMatch $match, User $user): array
    {
        $otherUser = $match->getOtherUser($user);
        
        return [
            'id' => $match->id,
            'user' => $otherUser,
            'profile' => $otherUser->profile,
            'type' => $match->match_type,
            'score' => $match->match_score,
            'reasons' => $match->match_reasons,
            'is_mutual' => $match->is_mutual,
            'user_liked' => $match->hasUserLiked($user),
            'quality_level' => $match->quality_level,
            'created_at' => $match->created_at,
            'last_interaction_at' => $match->last_interaction_at
        ];
    }

    /**
     * Get ML-based statistics
     */
    private function getMLStatistics(User $user): array
    {
        try {
            // Get matches from ML service
            \Log::info('Getting ML statistics for user: ' . $user->id);
            $matches = $this->mlMatchmakingService->getMatches($user, 100);
            \Log::info('ML service returned ' . count($matches) . ' matches');
            
            if (empty($matches)) {
                \Log::info('No matches found, returning zero statistics');
                return [
                    'total_matches' => 0,
                    'high_quality_matches' => 0,
                    'average_score' => 0,
                    'match_types' => []
                ];
            }
            
            $stats = [
                'total_matches' => count($matches),
                'high_quality_matches' => count(array_filter($matches, fn($m) => $m['score'] > 0.7)),
                'average_score' => count($matches) > 0 ? array_sum(array_column($matches, 'score')) / count($matches) : 0,
                'match_types' => []
            ];
            
            // Count by type
            foreach ($matches as $match) {
                $type = $match['type'];
                if (!isset($stats['match_types'][$type])) {
                    $stats['match_types'][$type] = 0;
                }
                $stats['match_types'][$type]++;
            }
            
            return $stats;
        } catch (\Exception $e) {
            Log::error('Error getting ML statistics: ' . $e->getMessage());
            
            // Return empty stats if ML service fails
            return [
                'total_matches' => 0,
                'high_quality_matches' => 0,
                'average_score' => 0,
                'match_types' => []
            ];
        }
    }

    /**
     * Train the ML model
     */
    public function trainMLModel(Request $request)
    {
        try {
            $success = $this->mlMatchmakingService->trainModel();
            
            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'ML model trained successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to train ML model'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Error training ML model: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to train ML model: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get ML service health status
     */
    public function getMLHealth(Request $request)
    {
        try {
            $health = $this->mlMatchmakingService->getHealthStatus();
            
            return response()->json([
                'success' => true,
                'health' => $health
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting ML health: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get ML health status'
            ], 500);
        }
    }

    /**
     * Get ML service statistics
     */
    public function getMLStats(Request $request)
    {
        try {
            $stats = $this->mlMatchmakingService->getStatistics();
            
            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting ML stats: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get ML statistics'
            ], 500);
        }
    }
}
