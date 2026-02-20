<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectAssignedNotification extends Notification
{
    use Queueable;

    public $project;

    public function __construct($project)
    {
        $this->project = $project;
    }

    public function via($notifiable)
    {
        return ['database', 'mail']; // Notify in-app and via Email
    }

    public function toArray($notifiable)
    {
        return [
            'project_id' => $this->project->id,
            'message' => 'Admin assigned you to: ' . $this->project->title,
            'link' => '/projects/' . $this->project->id
        ];
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Project Assignment: ' . $this->project->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have been assigned to a new project workspace in PM Studio.')
            ->line('Project Name: ' . $this->project->title)
            ->action('View Workspace', url('/projects/' . $this->project->id))
            ->line('Please check the activity stream for your first tasks.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
}
