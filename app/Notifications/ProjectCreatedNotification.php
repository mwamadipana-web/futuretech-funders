<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Project;

class ProjectCreatedNotification extends Notification
{
    use Queueable;

    protected $project;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project)
    {
        $this->project = $project;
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
        $studentName = $notifiable->name;
        $projectTitle = $this->project->title;
        $projectUrl = route('student-projects.show', $this->project);
        
        return (new MailMessage)
            ->subject('🎉 Project Successfully Created! - FutureTech Funders')
            ->greeting("Hello {$studentName}!")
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
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_title' => $this->project->title,
            'message' => "Your project '{$this->project->title}' has been successfully created!",
            'type' => 'project_created',
        ];
    }
}
