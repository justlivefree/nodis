<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForgotPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $newPassword
    )
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New password for login',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'forgot_password',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
