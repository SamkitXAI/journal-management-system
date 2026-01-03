<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class NewsletterWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;

    public function __construct(array $payload) { $this->payload = $payload; }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Subscription confirmed');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.newsletter_welcome');
    }

    public function attachments(): array { return []; }
}
