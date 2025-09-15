<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectLike;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProjectLikeController extends Controller
{
    /**
     * Like or unlike a project
     */
    public function toggle(Request $request, Project $project): JsonResponse
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to like projects'
            ], 401);
        }

        // Check if user already liked this project
        $existingLike = ProjectLike::where('user_id', $user->id)
            ->where('project_id', $project->id)
            ->first();

        if ($existingLike) {
            // User already liked, so unlike
            $existingLike->delete();
            
            return response()->json([
                'success' => true,
                'action' => 'unliked',
                'likes_count' => $project->likes()->count(),
                'message' => 'Project unliked successfully'
            ]);
        } else {
            // User hasn't liked, so like
            ProjectLike::create([
                'user_id' => $user->id,
                'project_id' => $project->id,
                'type' => 'like'
            ]);
            
            return response()->json([
                'success' => true,
                'action' => 'liked',
                'likes_count' => $project->likes()->count(),
                'message' => 'Project liked successfully'
            ]);
        }
    }

    /**
     * Get the current like status for a project
     */
    public function status(Project $project): JsonResponse
    {
        $user = auth()->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'is_liked' => false
            ]);
        }

        $like = ProjectLike::where('user_id', $user->id)
            ->where('project_id', $project->id)
            ->first();

        return response()->json([
            'success' => true,
            'is_liked' => $like ? true : false
        ]);
    }
}
