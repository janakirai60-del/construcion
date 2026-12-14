<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewQuoteRequestMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(public QuoteRequest $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New quote request: '.$this->quote->service_type.' — '.$this->quote->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-quote-request',
            with: ['inquiry' => $this->quote],
        );
    }
}
