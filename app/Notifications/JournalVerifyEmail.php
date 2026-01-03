<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;

class JournalVerifyEmail extends BaseVerifyEmail
{
    public function toMail($notifiable)
    {
        $journal = $notifiable->journal;  // get journal relationship

        $url = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verify your email for Parsvnath Publishing House' )
            ->greeting('Dear ' . $notifiable->name . ',')
            ->line('Thank you for registering with Parsvnath Publishing House.')
            ->line('Please click the button below to verify your email address.')
            ->action('Verify Email Address', $url)
            ->line('If you did not create an account, no further action is required.');
    }

    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'user.verification.verify',  // Make sure this matches your route
            Carbon::now()->addMinutes(60),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
}

