<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RatingController extends Controller
{
    /**
     * Store or update a rating for a project.
     */
    public function store(Request $request, Project $project)
    {
        $validator = Validator::make($request->all(), [
            'innovation' => 'required|numeric|min:0|max:10',
            'technical_feasibility' => 'required|numeric|min:0|max:10',
            'market_potential' => 'required|numeric|min:0|max:10',
            'team_capability' => 'required|numeric|min:0|max:10',
            'funding_readiness' => 'required|numeric|min:0|max:10',
            'overall_impact' => 'required|numeric|min:0|max:10',
            'review_comment' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if user has already rated this project
        $existingRating = $project->userRating();
        
        if ($existingRating) {
            // Update existing rating
            $existingRating->update($request->all());
            $rating = $existingRating->fresh();
            $message = 'Rating updated successfully!';
        } else {
            // Create new rating
            $rating = Rating::create([
                'project_id' => $project->id,
                'user_id' => Auth::id(),
                'innovation' => $request->innovation,
                'technical_feasibility' => $request->technical_feasibility,
                'market_potential' => $request->market_potential,
                'team_capability' => $request->team_capability,
                'funding_readiness' => $request->funding_readiness,
                'overall_impact' => $request->overall_impact,
                'review_comment' => $request->review_comment,
                'is_approved' => true
            ]);
            $message = 'Rating submitted successfully!';
        }

        // Load the user relationship for the response
        $rating->load('user');

        return response()->json([
            'success' => true,
            'message' => $message,
            'rating' => $rating
        ]);
    }

    /**
     * Get ratings for a specific project.
     */
    public function getProjectRatings(Project $project)
    {
        $ratings = $project->ratings()->with('user')->latest()->get();
        $averageRatings = $project->averageRatings();
        $userRating = $project->userRating();

        return response()->json([
            'success' => true,
            'ratings' => $ratings,
            'averageRatings' => $averageRatings,
            'userRating' => $userRating
        ]);
    }

    /**
     * Delete a rating (only by the rating author).
     */
    public function destroy(Rating $rating)
    {
        // Check if user can delete this rating
        if (Auth::id() !== $rating->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to delete this rating.'
            ], 403);
        }

        $rating->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rating deleted successfully!'
        ]);
    }

    /**
     * Get average ratings for a project.
     */
    public function getAverageRatings(Project $project)
    {
        $averageRatings = $project->averageRatings();
        $totalRatings = $project->ratings()->count();

        return response()->json([
            'success' => true,
            'averageRatings' => $averageRatings,
            'totalRatings' => $totalRatings
        ]);
    }
}
