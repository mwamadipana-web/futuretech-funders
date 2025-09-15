<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WelcomeController extends Controller
{
    /**
     * Display the welcome page with dynamic content
     */
    public function index()
    {
        // Get latest student projects for the dynamic section
        $latestProjects = Project::with(['student.user', 'ratings'])
            ->where(function($query) {
                $query->where('status', 'active')
                      ->orWhereNull('status'); // Handle projects without status field
            })
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();
        
                // Map the projects to the required format
        $latestProjects = $latestProjects->map(function ($project) {
            // Get real rating from the database or use default
            $rating = $this->getProjectRating($project);
            
            $projectImage = $this->getProjectImage($project);
            
            return [
                'id' => $project->id,
                'title' => $project->title,
                'image' => $projectImage,
                'image_url' => $projectImage ? $this->generateImageUrl($projectImage) : null,
                'rating' => $rating,
                'date' => $project->created_at->format('M d, Y'),
                'type' => 'Student Project',
                'student_name' => $project->student->user->name ?? 'Student',
                'url' => route('student-projects.show', $project),
            ];
        });

        // Get all projects with media for the news section (paginated)
        $allProjectsWithMedia = Project::with(['student.user', 'ratings', 'comments'])
            ->where(function($query) {
                $query->where('status', 'active')
                      ->orWhereNull('status');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->through(function ($project) {
                $projectImage = $this->getProjectImage($project);
                $rating = $this->getProjectRating($project);
                
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'image' => $projectImage,
                    'image_url' => $projectImage ? $this->generateImageUrl($projectImage) : null,
                    'rating' => $rating,
                    'date' => $project->created_at->format('M d, Y'),
                    'student_name' => $project->student->user->name ?? 'Student',
                    'url' => route('student-projects.show', $project),
                    'category' => $project->category ?: 'General',
                    'comments_count' => $project->comments ? $project->comments->count() : 0,
                    'description' => $project->short_description ?: Str::limit($project->description, 100),
                    'tags' => $project->tags ?: [],
                ];
            });

        // Get all projects for other sections (non-paginated)
        $allProjects = Project::with(['student.user', 'ratings', 'comments'])
            ->where(function($query) {
                $query->where('status', 'active')
                      ->orWhereNull('status');
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($project) {
                $projectImage = $this->getProjectImage($project);
                $rating = $this->getProjectRating($project);
                
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'image' => $projectImage,
                    'image_url' => $projectImage ? $this->generateImageUrl($projectImage) : null,
                    'rating' => $rating,
                    'date' => $project->created_at->format('M d, Y'),
                    'student_name' => $project->student->user->name ?? 'Student',
                    'url' => route('student-projects.show', $project),
                    'category' => $project->category ?: 'General',
                    'comments_count' => $project->comments ? $project->comments->count() : 0,
                    'description' => $project->short_description ?: Str::limit($project->description, 100),
                    'tags' => $project->tags ?: [],
                ];
            });

        // Get featured projects for the hero section
        $featuredProjects = Project::with(['student.user', 'ratings'])
            ->where('featured', true)
            ->where(function($query) {
                $query->where('status', 'active')
                      ->orWhereNull('status');
            })
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get()
            ->map(function ($project) {
                $projectImage = $this->getProjectImage($project);
                $rating = $this->getProjectRating($project);
                
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'image' => $projectImage,
                    'image_url' => $projectImage ? $this->generateImageUrl($projectImage) : null,
                    'rating' => $rating,
                    'date' => $project->created_at->format('M d, Y'),
                    'student_name' => $project->student->user->name ?? 'Student',
                    'url' => route('student-projects.show', $project),
                ];
            });



        return view('welcome', compact('latestProjects', 'allProjectsWithMedia', 'featuredProjects', 'allProjects'));
    }

    /**
     * Get a project image from the database with proper fallbacks
     */
    private function getProjectImage($project)
    {
        // First priority: cover_photo field
        if ($project->cover_photo && !empty(trim($project->cover_photo))) {
            $formattedPath = $this->formatImagePath($project->cover_photo);
            if ($this->imageExists($formattedPath)) {
                return $formattedPath;
            }
        }
        
        // Second priority: images array from new media structure
        if ($project->images && is_array($project->images)) {
            foreach ($project->images as $image) {
                if (!empty($image)) {
                    if (is_array($image) && isset($image['path']) && !empty($image['path'])) {
                        $formattedPath = $this->formatImagePath($image['path']);
                        if ($this->imageExists($formattedPath)) {
                            return $formattedPath;
                        }
                    } elseif (is_string($image) && !empty(trim($image))) {
                        $formattedPath = $this->formatImagePath($image);
                        if ($this->imageExists($formattedPath)) {
                            return $formattedPath;
                        }
                    }
                }
            }
        }
        
        // Third priority: legacy project_images field
        if ($project->project_images && !empty(trim($project->project_images))) {
            if (is_string($project->project_images) && str_starts_with($project->project_images, '[')) {
                // JSON array, get first valid image
                $images = json_decode($project->project_images, true);
                if (is_array($images) && !empty($images)) {
                    foreach ($images as $image) {
                        if (!empty($image)) {
                            $formattedPath = $this->formatImagePath($image);
                            if ($this->imageExists($formattedPath)) {
                                return $formattedPath;
                            }
                        }
                    }
                }
            } else {
                // Single image path
                $formattedPath = $this->formatImagePath($project->project_images);
                if ($this->imageExists($formattedPath)) {
                    return $formattedPath;
                }
            }
        }
        
        // Fourth priority: project_videos (use first frame or thumbnail)
        if ($project->project_videos && is_array($project->project_videos) && !empty($project->project_videos)) {
            foreach ($project->project_videos as $video) {
                if (!empty($video) && is_array($video) && isset($video['thumbnail'])) {
                    $formattedPath = $this->formatImagePath($video['thumbnail']);
                    if ($this->imageExists($formattedPath)) {
                        return $formattedPath;
                    }
                }
            }
        }
        
        // Last resort: return null to indicate no image available
        return null;
    }
    
    /**
     * Format image path to ensure proper URL generation
     */
    private function formatImagePath($imagePath)
    {
        if (empty($imagePath)) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }
        
        // If it's a storage path, ensure it's properly formatted
        if (str_starts_with($imagePath, 'projects/') || str_starts_with($imagePath, 'storage/')) {
            return $imagePath;
        }
        
        // If it's a relative path, assume it's in storage
        if (!str_starts_with($imagePath, '/') && !str_starts_with($imagePath, 'http')) {
            return 'projects/' . $imagePath;
        }
        
        return $imagePath;
    }
    
    /**
     * Check if an image file exists and is accessible
     */
    private function imageExists($imagePath)
    {
        if (empty($imagePath)) {
            return false;
        }
        
        // If it's a full URL, assume it exists
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return true;
        }
        
        // Check if it's a storage path
        if (str_starts_with($imagePath, 'projects/') || str_starts_with($imagePath, 'storage/')) {
            $fullPath = storage_path('app/public/' . $imagePath);
            return file_exists($fullPath);
        }
        
        // Check if it's a public path
        if (str_starts_with($imagePath, '/')) {
            $fullPath = public_path($imagePath);
            return file_exists($fullPath);
        }
        
        // Check relative path in public
        $fullPath = public_path($imagePath);
        return file_exists($fullPath);
    }
    
    /**
     * Generate proper image URL for display
     */
    private function generateImageUrl($imagePath)
    {
        if (empty($imagePath)) {
            return null;
        }
        
        // If it's already a full URL, return as is
        if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
            return $imagePath;
        }
        
        // If it's a storage path, generate storage URL
        if (str_starts_with($imagePath, 'projects/') || str_starts_with($imagePath, 'storage/')) {
            return asset('storage/' . $imagePath);
        }
        
        // If it's a public path, generate asset URL
        if (str_starts_with($imagePath, '/')) {
            return asset(ltrim($imagePath, '/'));
        }
        
        // Assume it's a relative path in public
        return asset($imagePath);
    }
    
    /**
     * Get the real project rating from the database or return a default
     */
    private function getProjectRating($project)
    {
        try {
            // Get the average rating from the ratings table
            $avgRating = $project->ratings()
                ->where('is_approved', 1)
                ->avg('overall_rating');
            
            if ($avgRating !== null) {
                return number_format($avgRating, 1);
            }
            
            // If no ratings, calculate a score based on project completeness
            $completenessScore = $this->calculateProjectCompleteness($project);
            return number_format($completenessScore, 1);
            
        } catch (\Exception $e) {
            // Fallback to a default rating based on project status
            return $project->status === 'active' ? '8.0' : '7.5';
        }
    }
    
    /**
     * Calculate a project completeness score based on filled fields
     */
    private function calculateProjectCompleteness($project)
    {
        $fields = [
            'description', 'short_description', 'problem_statement', 
            'solution_overview', 'target_market', 'business_model',
            'technology_stack', 'development_stage', 'funding_amount_needed',
            'timeline', 'team_size', 'cover_photo', 'images'
        ];
        
        $filledFields = 0;
        foreach ($fields as $field) {
            if (!empty($project->$field)) {
                $filledFields++;
            }
        }
        
        // Calculate percentage and convert to 6.0-9.5 scale
        $percentage = ($filledFields / count($fields)) * 100;
        $baseScore = 6.0;
        $maxBonus = 3.5;
        $bonus = ($percentage / 100) * $maxBonus;
        
        return $baseScore + $bonus;
    }
}
