<?php

namespace App\Notifications;

use App\Models\Journal;
use App\Models\JournalUser;
use App\Models\Manuscript;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ManuscriptSubmittedToEditor extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public JournalUser $author,
        public Journal $journal,
        public Manuscript $manuscript,
        public string $storagePath,
        public string $downloadFilename,
        public ?string $mime = null,
    ) {}

    public function via($notifiable) { return ['mail']; }

    public function toMail($notifiable)
    {
        $msg = (new MailMessage)
            ->subject('Manuscript Submission')
            ->greeting('New Manuscript Submitted')
            ->line("Name: {$this->author->name}")
            ->line("Phone: ".($this->author->contact_number ?? 'N/A'))
            ->line("Title: {$this->manuscript->title}")
            ->line("College: ".($this->author->college ?? 'N/A'))
            ->line("Address: ".($this->author->address ?? 'N/A'))
            ->line('')
            ->line('Please find the manuscript attached below.')
            ->line("Journal: {$this->journal->name}")
            ->line("Authors: ".($this->manuscript->authors ?? 'N/A'))
            ->line("Manuscript ID: MS-{$this->manuscript->id}");

        // attach the uploaded file from storage
        $msg->attach(storage_path('app/public/'.$this->storagePath), [
            'as'   => $this->downloadFilename,
            'mime' => $this->mime,
        ]);

        // make replies go to the author
        if (!empty($this->author->email)) {
            $msg->replyTo($this->author->email, $this->author->name ?? null);
        }

        return $msg;
    }
}
