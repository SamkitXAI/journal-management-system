<?php

namespace App\Notifications;

use App\Models\Journal;
use App\Models\JournalUser;
use App\Models\Manuscript;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ManuscriptAcknowledgementToAuthor extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public JournalUser $author,
        public Journal $journal,
        public Manuscript $manuscript,
    ) {}

    public function via($notifiable) { return ['mail']; }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('We received your manuscript')
            ->greeting("Hello {$this->author->name},")
            ->line('Thank you for your submission. This is to acknowledge that we have received your manuscript.')
            ->line("Title: {$this->manuscript->title}")
            ->line("Journal: {$this->journal->name}")
            ->line("Manuscript ID: MS-{$this->manuscript->id}")
            ->line('Our editorial team will review it and get back to you. You may reply to this email for any updates.')
            ->salutation('Regards, Editorial Office');
    }
}
