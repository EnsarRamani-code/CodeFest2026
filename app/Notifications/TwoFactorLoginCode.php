<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorLoginCode extends Notification
{
    use Queueable;

    public function __construct(public readonly string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your FixMyBlock sign-in code')
            ->greeting('Your sign-in code')
            ->line('Enter this one-time code to finish signing in to FixMyBlock:')
            ->line($this->code)
            ->line('This code expires in 10 minutes. If you did not try to sign in, you can ignore this email.')
            ->salutation('— FixMyBlock');
    }
}
