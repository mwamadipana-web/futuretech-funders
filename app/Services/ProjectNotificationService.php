<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\Models\Student;
use App\Models\Mentor;
use App\Models\Investor;
use App\Notifications\ProjectCreatedMultiUserNotification;
use Illuminate\Support\Facades\Notification;

class ProjectNotificationService
{
    /**
     * Send notifications to all relevant users when a project is created
     */
    public function sendProjectCreatedNotifications(Project $project): void
    {
        // 1. Send notification to project creator (student)
        $this->notifyProjectCreator($project);
        
        // 2. Send notifications to mentors
        $this->notifyMentors($project);
        
        // 3. Send notifications to investors
        $this->notifyInvestors($project);
        
        // 4. Send notifications to subscribed users
        $this->notifySubscribedUsers($project);
    }

    /**
     * Notify the project creator (student)
     */
    private function notifyProjectCreator(Project $project): void
    {
        if ($project->student && $project->student->user) {
            $user = $project->student->user;
            $user->notify(new ProjectCreatedMultiUserNotification($project, 'creator'));
        }
    }

    /**
     * Notify mentors about new project
     */
    private function notifyMentors(Project $project): void
    {
        // Get all mentors
        $mentors = Mentor::with('user')->get();
        
        foreach ($mentors as $mentor) {
            if ($mentor->user) {
                // Check if mentor is interested in this project category
                if ($this->shouldNotifyMentor($mentor, $project)) {
                    $mentor->user->notify(new ProjectCreatedMultiUserNotification($project, 'mentor'));
                }
            }
        }
    }

    /**
     * Notify investors about new project
     */
    private function notifyInvestors(Project $project): void
    {
        // Get all investors
        $investors = Investor::with('user')->get();
        
        foreach ($investors as $investor) {
            if ($investor->user) {
                // Check if investor is interested in this project category
                if ($this->shouldNotifyInvestor($investor, $project)) {
                    $investor->user->notify(new ProjectCreatedMultiUserNotification($project, 'investor'));
                }
            }
        }
    }

    /**
     * Notify subscribed users about new project
     */
    private function notifySubscribedUsers(Project $project): void
    {
        // Get users who have opted in to project notifications
        $subscribedUsers = User::where('user_type', '!=', 'student')
            ->where('project_notifications_enabled', true)
            ->get();
        
        foreach ($subscribedUsers as $user) {
            // Avoid duplicate notifications (if user is already a mentor or investor)
            if (!$this->isUserAlreadyNotified($user, $project)) {
                $user->notify(new ProjectCreatedMultiUserNotification($project, 'subscriber'));
            }
        }
    }

    /**
     * Check if mentor should be notified about this project
     */
    private function shouldNotifyMentor(Mentor $mentor, Project $project): bool
    {
        // Check if mentor has expertise in project category
        if ($mentor->expertise && $project->category) {
            $expertise = is_array($mentor->expertise) ? $mentor->expertise : [$mentor->expertise];
            $projectCategories = is_array($project->category) ? $project->category : [$project->category];
            
            foreach ($expertise as $exp) {
                foreach ($projectCategories as $cat) {
                    if (stripos($exp, $cat) !== false || stripos($cat, $exp) !== false) {
                        return true;
                    }
                }
            }
        }
        
        // If no specific expertise match, notify all mentors
        return true;
    }

    /**
     * Check if investor should be notified about this project
     */
    private function shouldNotifyInvestor(Investor $investor, Project $project): bool
    {
        // Check if investor is interested in project category
        if ($investor->investment_interests && $project->category) {
            $interests = is_array($investor->investment_interests) ? $investor->investment_interests : [$investor->investment_interests];
            $projectCategories = is_array($project->category) ? $project->category : [$project->category];
            
            foreach ($interests as $interest) {
                foreach ($projectCategories as $cat) {
                    if (stripos($interest, $cat) !== false || stripos($cat, $interest) !== false) {
                        return true;
                    }
                }
            }
        }
        
        // If no specific interest match, notify all investors
        return true;
    }

    /**
     * Check if user has already been notified (to avoid duplicates)
     */
    private function isUserAlreadyNotified(User $user, Project $project): bool
    {
        // Check if user is the project creator
        if ($project->student && $project->student->user_id === $user->id) {
            return true;
        }
        
        // Check if user is a mentor
        if ($user->mentor) {
            return true;
        }
        
        // Check if user is an investor
        if ($user->investor) {
            return true;
        }
        
        return false;
    }

    /**
     * Get notification statistics for a project
     */
    public function getNotificationStats(Project $project): array
    {
        $mentorCount = Mentor::count();
        $investorCount = Investor::count();
        $subscribedCount = User::where('user_type', '!=', 'student')
            ->where('project_notifications_enabled', true)
            ->count();
        
        return [
            'project_creator' => 1,
            'mentors' => $mentorCount,
            'investors' => $investorCount,
            'subscribed_users' => $subscribedCount,
            'total_notifications' => 1 + $mentorCount + $investorCount + $subscribedCount
        ];
    }
}
