<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminReplyMail;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class QuoteRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $quotes = QuoteRequest::with('handler')
            ->when($query !== '', fn ($q) => $q->where(function ($sub) use ($query) {
                $sub->where('name', 'like', '%'.$query.'%')
                    ->orWhere('email', 'like', '%'.$query.'%')
                    ->orWhere('phone', 'like', '%'.$query.'%')
                    ->orWhere('location', 'like', '%'.$query.'%');
            }))
            ->when($status && in_array($status, QuoteRequest::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.quotes.index', [
            'quotes' => $quotes,
            'statuses' => QuoteRequest::STATUSES,
            'filters' => ['q' => $query, 'status' => $status],
            'newCount' => QuoteRequest::where('status', 'New')->count(),
        ]);
    }

    public function show(QuoteRequest $quote): View
    {
        return view('admin.quotes.show', [
            'quote' => $quote,
            'statuses' => QuoteRequest::STATUSES,
        ]);
    }

    public function update(Request $request, QuoteRequest $quote): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(QuoteRequest::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $quote->update($validated + ['handled_by' => auth()->id()]);

        return back()->with('success', 'Quote request updated.');
    }

    public function reply(Request $request, QuoteRequest $quote): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $quote->update([
            'handled_by' => auth()->id(),
            'last_replied_at' => now(),
            'status' => $quote->status === 'New' ? 'Contacted' : $quote->status,
        ]);

        try {
            Mail::to($quote->email)->send(new AdminReplyMail($quote->name, $validated['subject'], $validated['message']));
            $notice = 'Reply email sent to '.$quote->name.'. Status set to '.$quote->status.'.';
        } catch (Throwable $e) {
            Log::warning('Admin reply email failed: '.$e->getMessage());
            $notice = 'Reply recorded, but the email could not be delivered. Please contact the customer directly.';
        }

        return redirect()->route('admin.quotes.show', $quote)->with('success', $notice);
    }

    public function destroy(QuoteRequest $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('success', 'Quote request deleted.');
    }
}
