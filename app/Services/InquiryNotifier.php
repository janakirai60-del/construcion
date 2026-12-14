<?php

namespace App\Services;

use App\Mail\InquiryConfirmationMail;
use App\Mail\NewContactMessageMail;
use App\Mail\NewQuoteRequestMail;
use App\Models\ContactMessage;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryNotifier
{
    /**
     * Notify the admin team (email + optional WhatsApp webhook) and send
     * the customer a confirmation. Notification failures are logged and
     * never block the customer's submission.
     */
    public function notify(ContactMessage|QuoteRequest $inquiry): void
    {
        $isQuote = $inquiry instanceof QuoteRequest;
        $adminUrl = $isQuote
            ? route('admin.quotes.show', $inquiry)
            : route('admin.messages.show', $inquiry);

        try {
            $adminEmail = config('mandala.email');
            if ($adminEmail) {
                Mail::to($adminEmail)->send(
                    $isQuote
                        ? new NewQuoteRequestMail($inquiry)
                        : new NewContactMessageMail($inquiry)
                );
            }
        } catch (Throwable $e) {
            Log::warning('Admin inquiry email failed: '.$e->getMessage());
        }

        try {
            Mail::to($inquiry->email)->send(new InquiryConfirmationMail($inquiry, $isQuote ? 'quote' : 'contact'));
        } catch (Throwable $e) {
            Log::warning('Inquiry confirmation email failed: '.$e->getMessage());
        }

        $this->sendWhatsAppWebhook($inquiry, $isQuote, $adminUrl);
    }

    private function sendWhatsAppWebhook(ContactMessage|QuoteRequest $inquiry, bool $isQuote, string $adminUrl): void
    {
        $webhookUrl = config('services.whatsapp.webhook_url');

        if (! $webhookUrl) {
            return;
        }

        $text = $isQuote
            ? "New quote request on Mandala Construction\n"
                ."Client: {$inquiry->name} ({$inquiry->phone})\n"
                ."Service: {$inquiry->service_type}\n"
                .'Budget: '.($inquiry->budget_range ?: 'Not provided')."\n"
                .'Location: '.($inquiry->location ?: 'Not provided')."\n"
                ."Details: {$adminUrl}"
            : "New website enquiry on Mandala Construction\n"
                ."From: {$inquiry->name} ({$inquiry->phone})\n"
                ."Subject: {$inquiry->subject}\n"
                ."Details: {$adminUrl}";

        try {
            $request = Http::acceptJson()->timeout(10);
            $token = config('services.whatsapp.webhook_token');
            if ($token) {
                $request = $request->withToken($token);
            }

            $request->post($webhookUrl, [
                'type' => $isQuote ? 'quote_request' : 'contact_message',
                'reference_id' => $inquiry->id,
                'to' => WhatsAppService::companyNumber(),
                'customer_name' => $inquiry->name,
                'customer_phone' => $inquiry->phone,
                'customer_email' => $inquiry->email,
                'text' => $text,
                'admin_url' => $adminUrl,
            ]);
        } catch (Throwable $e) {
            Log::warning('WhatsApp inquiry webhook failed: '.$e->getMessage());
        }
    }
}
