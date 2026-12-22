<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class SchoolVerifyEmailNotification extends Notification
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
        $verifyUrl = URL::temporarySignedRoute(
            'school.verify-email',
            now()->addHours(48),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1((string) $notifiable->email),
            ],
        );

        return (new MailMessage)
            ->subject('Verify Your School Registration — '.config('app.name', 'maths'))
            ->greeting("Hello {$notifiable->name},")
            ->line('Thank you for registering your school on '.config('app.name', 'maths').'.')
            ->line('Please verify your email address below. Once verified, an administrator will review and activate your school portal access.')
            ->action('Verify School Email', $verifyUrl)
            ->line('This verification link expires in 48 hours.');
    }
}
