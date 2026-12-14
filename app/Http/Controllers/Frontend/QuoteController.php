<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuoteRequest;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Services\InquiryNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function create(): View
    {
        return view('pages.quote', [
            'services' => Service::active()->get(),
        ]);
    }

    public function store(StoreQuoteRequest $request, InquiryNotifier $notifier): RedirectResponse
    {
        $data = $request->validated();
        unset($data['company_website'], $data['form_started_at']);
        $data['service_id'] = Service::where('name', $data['service_type'])->value('id');

        $quote = QuoteRequest::create($data);
        $notifier->notify($quote);

        return redirect()
            ->route('quote')
            ->with('success', 'Your quote request has been submitted successfully. A project consultant will contact you within 24 hours.');
    }
}
