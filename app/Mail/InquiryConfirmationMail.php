<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InquiryConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage|QuoteRequest $inquiry, public string $type) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->type === 'quote'
                ? 'We received your quote request — Mandala Construction'
                : 'We received your message — Mandala Construction',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inquiry-confirmation',
            with: ['inquiry' => $this->inquiry, 'type' => $this->type],
        );
    }
}
