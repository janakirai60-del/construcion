<?php

namespace Tests\Feature;

use App\Mail\AdminReplyMail;
use App\Mail\InquiryConfirmationMail;
use App\Mail\NewContactMessageMail;
use App\Mail\NewQuoteRequestMail;
use App\Models\ContactMessage;
use App\Models\QuoteRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InquiryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
    }

    private function admin(): User
    {
        return User::where('email', env('ADMIN_EMAIL', 'admin@mandalaconstruction.com'))->firstOrFail();
    }

    private function quotePayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Sarah Quinn',
            'email' => 'sarah@example.com',
            'phone' => '+1 555 222 3344',
            'service_type' => 'General Contracting',
            'budget_range' => '$150,000 - $500,000',
            'location' => 'Plano, TX',
            'preferred_date' => now()->addMonths(2)->toDateString(),
            'message' => 'We need a 4,000 sq ft warehouse shell with office fit-out on our Plano lot.',
            'company_website' => '',
            'form_started_at' => time() - 30,
        ], $overrides);
    }

    private function contactPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Tom Alvarez',
            'email' => 'tom@example.com',
            'phone' => '+1 555 777 8899',
            'subject' => 'Renovation timeline question',
            'message' => 'How long does a typical kitchen renovation take with your team?',
            'company_website' => '',
            'form_started_at' => time() - 30,
        ], $overrides);
    }

    public function test_quote_submission_stores_and_notifies_admin_and_customer(): void
    {
        Config::set('services.whatsapp.webhook_url', 'https://hooks.example.test/whatsapp');
        Http::fake(['hooks.example.test/*' => Http::response(['ok' => true], 200)]);

        $this->post('/quote', $this->quotePayload())->assertRedirect(route('quote'));

        $quote = QuoteRequest::firstOrFail();
        $this->assertSame('New', $quote->status);
        $this->assertSame('Plano, TX', $quote->location);

        Mail::assertQueued(NewQuoteRequestMail::class, fn ($mail) => $mail->hasTo(config('mandala.email')));
        Mail::assertQueued(InquiryConfirmationMail::class, fn ($mail) => $mail->hasTo('sarah@example.com'));

        Http::assertSent(fn ($request) => str_contains($request->url(), 'hooks.example.test/whatsapp')
            && $request['type'] === 'quote_request'
            && $request['customer_name'] === 'Sarah Quinn');
    }

    public function test_contact_submission_stores_and_notifies(): void
    {
        $this->post('/contact', $this->contactPayload())->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', ['email' => 'tom@example.com', 'is_read' => false]);
        Mail::assertQueued(NewContactMessageMail::class, fn ($mail) => $mail->hasTo(config('mandala.email')));
        Mail::assertQueued(InquiryConfirmationMail::class, fn ($mail) => $mail->hasTo('tom@example.com'));
    }

    public function test_honeypot_submission_is_rejected(): void
    {
        $this->post('/quote', $this->quotePayload(['company_website' => 'https://spam.example.com']))
            ->assertSessionHasErrors('company_website');

        $this->assertSame(0, QuoteRequest::count());
    }

    public function test_instant_submission_is_rejected(): void
    {
        $this->post('/contact', $this->contactPayload(['form_started_at' => time()]))
            ->assertSessionHasErrors('form_started_at');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_quote_validation_requires_full_details(): void
    {
        $this->post('/quote', $this->quotePayload([
            'location' => '',
            'budget_range' => '',
            'message' => 'Short.',
            'phone' => 'abc',
        ]))->assertSessionHasErrors(['location', 'budget_range', 'message', 'phone']);

        $this->assertSame(0, QuoteRequest::count());
    }

    public function test_admin_can_reply_to_quote_and_status_updates(): void
    {
        $this->post('/quote', $this->quotePayload())->assertRedirect();
        $quote = QuoteRequest::firstOrFail();
        Mail::fake();

        $this->actingAs($this->admin())
            ->post('/admin/quotes/'.$quote->id.'/reply', [
                'subject' => 'Your Mandala quote request',
                'message' => 'Thanks Sarah, we have reviewed your warehouse scope and can site-visit Tuesday morning.',
            ])
            ->assertRedirect(route('admin.quotes.show', $quote));

        $quote->refresh();
        $this->assertSame('Contacted', $quote->status);
        $this->assertNotNull($quote->last_replied_at);
        Mail::assertQueued(AdminReplyMail::class, fn ($mail) => $mail->hasTo('sarah@example.com'));
    }

    public function test_admin_can_update_quote_status_notes_and_filter(): void
    {
        $this->post('/quote', $this->quotePayload())->assertRedirect();
        $quote = QuoteRequest::firstOrFail();

        $this->actingAs($this->admin())
            ->patch('/admin/quotes/'.$quote->id, [
                'status' => 'Under Review',
                'admin_notes' => 'Call after 2pm; budget approved in principle.',
            ])
            ->assertRedirect();

        $quote->refresh();
        $this->assertSame('Under Review', $quote->status);
        $this->assertSame($this->admin()->id, $quote->handled_by);

        $this->actingAs($this->admin())
            ->get('/admin/quotes?status=Under+Review&q=Sarah')
            ->assertOk()
            ->assertSee('Sarah Quinn');

        $this->actingAs($this->admin())
            ->get('/admin/quotes?status=Completed&q=Sarah')
            ->assertOk()
            ->assertDontSee('Sarah Quinn');
    }

    public function test_admin_message_reply_notes_and_whatsapp_link(): void
    {
        $this->post('/contact', $this->contactPayload())->assertRedirect();
        $message = ContactMessage::firstOrFail();
        Mail::fake();

        $this->assertStringContainsString('wa.me/15557778899', $message->whatsapp_url);

        $this->actingAs($this->admin())
            ->post('/admin/messages/'.$message->id.'/reply', [
                'subject' => 'Re: Renovation timeline question',
                'message' => 'Hi Tom, a typical kitchen renovation takes 6–8 weeks including cabinetry lead time.',
            ])
            ->assertRedirect(route('admin.messages.show', $message));

        $message->refresh();
        $this->assertTrue($message->is_read);
        $this->assertNotNull($message->last_replied_at);
        Mail::assertQueued(AdminReplyMail::class);

        $this->actingAs($this->admin())
            ->patch('/admin/messages/'.$message->id, ['admin_notes' => 'Prefers morning callbacks.'])
            ->assertRedirect();
        $this->assertSame('Prefers morning callbacks.', $message->fresh()->admin_notes);
    }
}
