<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SchoolApprovedNotification extends Notification
{
    use Queueable;

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('School Portal Approved — '.config('app.name', 'maths'))
            ->greeting("Hello {$notifiable->name},")
            ->line('Your school registration has been approved and activated.')
            ->line('You can now sign in to the School Portal to view your registration and manage your participants.')
            ->action('Sign In to School Portal', url('/school/login'));
    }
}
