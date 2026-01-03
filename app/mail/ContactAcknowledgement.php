<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Address;

class ContactAcknowledgement extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We received your message',
            // Replying goes to your site’s from-address
            replyTo: [new Address(config('mail.from.address'), config('mail.from.name'))]
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact_ack'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
