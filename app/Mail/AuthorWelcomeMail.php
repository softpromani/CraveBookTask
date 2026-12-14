<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AuthorWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User $author,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to CraveBooks — Your Author Account is Ready',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.author-welcome',
        );
    }
}
