<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Project;
use App\Models\User;

class ProjectCreatedMultiUserNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $project;
    protected $notificationType; // 'creator', 'mentor', 'investor', 'subscriber'

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project, string $notificationType = 'creator')
    {
        $this->project = $project;
        $this->notificationType = $notificationType;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $userName = $notifiable->name;
        $projectTitle = $this->project->title;
        $projectUrl = route('student-projects.show', $this->project);
        $studentName = $this->project->student->user->name ?? 'A student';
        
        switch ($this->notificationType) {
            case 'creator':
                return $this->getCreatorEmail($userName, $projectTitle, $projectUrl);
            case 'mentor':
                return $this->getMentorEmail($userName, $projectTitle, $projectUrl, $studentName);
            case 'investor':
                return $this->getInvestorEmail($userName, $projectTitle, $projectUrl, $studentName);
            case 'subscriber':
                return $this->getSubscriberEmail($userName, $projectTitle, $projectUrl, $studentName);
            default:
                return $this->getCreatorEmail($userName, $projectTitle, $projectUrl);
        }
    }

    /**
     * Email for project creator
     */
    private function getCreatorEmail(string $userName, string $projectTitle, string $projectUrl): MailMessage
    {
        return (new MailMessage)
            ->subject('🎉 Project Successfully Created! - FutureTech Funders')
            ->greeting("Hello {$userName}!")
            ->line("Congratulations! Your project **{$projectTitle}** has been successfully created and is now live on FutureTech Funders.")
            ->line("Your project is now visible to potential investors, mentors, and the entire FutureTech Funders community.")
            ->action('View Your Project', $projectUrl)
            ->line("**What happens next?**")
            ->line("• Your project will be reviewed by our team")
            ->line("• Investors and mentors can now discover your project")
            ->line("• You'll receive notifications about project engagement")
            ->line("• Track funding progress and investor interest")
            ->line("**Project Details:**")
            ->line("• **Title:** {$projectTitle}")
            ->line("• **Category:** " . ($this->project->category ?? 'Not specified'))
            ->line("• **Development Stage:** " . ($this->project->development_stage ?? 'Not specified'))
            ->line("• **Funding Needed:** $" . number_format($this->project->funding_amount_needed ?? 0))
            ->line("• **Created:** " . $this->project->created_at->format('F j, Y'))
            ->line("**Need help?** Our support team is here to assist you with any questions about your project or the platform.")
            ->line("Thank you for being part of the FutureTech Funders community!")
            ->salutation("Best regards,\nThe FutureTech Funders Team");
    }

    /**
     * Email for mentors
     */
    private function getMentorEmail(string $userName, string $projectTitle, string $projectUrl, string $studentName): MailMessage
    {
        return (new MailMessage)
            ->subject('🚀 New Student Project Available for Mentoring - FutureTech Funders')
            ->greeting("Hello {$userName}!")
            ->line("A new student project has been created that might interest you as a mentor!")
            ->line("**Project:** {$projectTitle}")
            ->line("**Student:** {$studentName}")
            ->line("**Category:** " . ($this->project->category ?? 'Not specified'))
            ->line("**Development Stage:** " . ($this->project->development_stage ?? 'Not specified'))
            ->line("**Funding Needed:** $" . number_format($this->project->funding_amount_needed ?? 0))
            ->action('View Project Details', $projectUrl)
            ->line("**Why this project might interest you:**")
            ->line("• Fresh innovation from student perspective")
            ->line("• Opportunity to shape future tech leaders")
            ->line("• Potential for long-term collaboration")
            ->line("• Access to cutting-edge student ideas")
            ->line("**Take Action:**")
            ->line("• Review the project details")
            ->line("• Contact the student if interested")
            ->line("• Offer guidance and mentorship")
            ->line("• Help them succeed in their journey")
            ->line("Thank you for supporting student innovation!")
            ->salutation("Best regards,\nThe FutureTech Funders Team");
    }

    /**
     * Email for investors
     */
    private function getInvestorEmail(string $userName, string $projectTitle, string $projectUrl, string $studentName): MailMessage
    {
        return (new MailMessage)
            ->subject('💡 New Investment Opportunity - FutureTech Funders')
            ->greeting("Hello {$userName}!")
            ->line("A promising new student project has been created that might be of investment interest!")
            ->line("**Project:** {$projectTitle}")
            ->line("**Student:** {$studentName}")
            ->line("**Category:** " . ($this->project->category ?? 'Not specified'))
            ->line("**Development Stage:** " . ($this->project->development_stage ?? 'Not specified'))
            ->line("**Funding Needed:** $" . number_format($this->project->funding_amount_needed ?? 0))
            ->line("**Equity Offered:** " . ($this->project->equity_offered ?? 'Not specified') . "%")
            ->action('View Investment Details', $projectUrl)
            ->line("**Investment Highlights:**")
            ->line("• Early-stage opportunity with high growth potential")
            ->line("• Student innovation with fresh perspectives")
            ->line("• Access to emerging technologies")
            ->line("• Potential for significant ROI")
            ->line("**Next Steps:**")
            ->line("• Review the project thoroughly")
            ->line("• Analyze the business model and market potential")
            ->line("• Contact the student for discussions")
            ->line("• Consider due diligence process")
            ->line("Don't miss out on this opportunity!")
            ->salutation("Best regards,\nThe FutureTech Funders Team");
    }

    /**
     * Email for subscribed users
     */
    private function getSubscriberEmail(string $userName, string $projectTitle, string $projectUrl, string $studentName): MailMessage
    {
        return (new MailMessage)
            ->subject('🔔 New Project Alert - FutureTech Funders')
            ->greeting("Hello {$userName}!")
            ->line("A new exciting project has been created on FutureTech Funders!")
            ->line("**Project:** {$projectTitle}")
            ->line("**Student:** {$studentName}")
            ->line("**Category:** " . ($this->project->category ?? 'Not specified'))
            ->line("**Development Stage:** " . ($this->project->development_stage ?? 'Not specified'))
            ->action('Explore This Project', $projectUrl)
            ->line("**Why this matters:**")
            ->line("• Stay updated on latest student innovations")
            ->line("• Discover emerging technologies early")
            ->line("• Support student entrepreneurship")
            ->line("• Be part of the innovation ecosystem")
            ->line("**Get Involved:**")
            ->line("• Share the project with your network")
            ->line("• Provide feedback and suggestions")
            ->line("• Consider supporting the project")
            ->line("• Connect with the student team")
            ->line("Stay tuned for more exciting projects!")
            ->salutation("Best regards,\nThe FutureTech Funders Team");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_title' => $this->project->title,
            'notification_type' => $this->notificationType,
            'message' => "New project '{$this->project->title}' notification",
            'type' => 'project_created_multi_user',
        ];
    }
}
