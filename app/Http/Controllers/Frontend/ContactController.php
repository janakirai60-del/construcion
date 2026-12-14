<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use App\Services\InquiryNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(StoreContactRequest $request, InquiryNotifier $notifier): RedirectResponse
    {
        $data = $request->validated();
        unset($data['company_website'], $data['form_started_at']);

        $message = ContactMessage::create($data);
        $notifier->notify($message);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you. Your message has been received — our team will reply within one business day.');
    }
}
