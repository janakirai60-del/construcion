<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminReplyMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $customerName,
        public string $replySubject,
        public string $replyBody,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->replySubject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-reply',
            with: [
                'customerName' => $this->customerName,
                'replyBody' => $this->replyBody,
            ],
        );
    }
}
