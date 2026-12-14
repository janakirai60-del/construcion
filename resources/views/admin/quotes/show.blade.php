@extends('layouts.admin')

@section('title', 'Quote Request Details')

@section('content')
<a href="{{ route('admin.quotes.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Quote Requests</a>

<div class="mt-5 grid lg:grid-cols-[1.5fr_1fr] gap-6 items-start">
    <div class="bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
        <h1 class="text-2xl font-extrabold text-navy">{{ $quote->service_type }}</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">{{ $quote->created_at->format('d F Y, H:i') }}@if($quote->handler) &middot; Handled by {{ $quote->handler->name }} @endif @if($quote->has_reply)&middot; Last reply {{ $quote->last_replied_at->format('d M Y') }}@endif</p>
        <div class="gold-rule mt-5"></div>
        <dl class="mt-7 grid sm:grid-cols-2 gap-x-8 gap-y-5 text-sm">
            @foreach([
                ['Client Name', $quote->name],
                ['Email', $quote->email],
                ['Phone', $quote->phone],
                ['Budget Range', $quote->budget_range ?? 'Not provided'],
                ['Location', $quote->location ?? 'Not provided'],
                ['Preferred Start', $quote->preferred_date?->format('d F Y') ?? 'Not provided'],
            ] as [$label, $value])
                <div>
                    <dt class="text-[11px] font-extrabold uppercase tracking-widest text-navy-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-bold text-navy">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
        <div class="mt-8 border-t border-navy/10 pt-7">
            <h2 class="text-[11px] font-extrabold uppercase tracking-widest text-navy-muted">Project Details</h2>
            <p class="mt-3 leading-relaxed text-navy/85 whitespace-pre-line">{{ $quote->message ?: 'No additional details were provided.' }}</p>
        </div>
    </div>

    <aside class="space-y-6">
        <form method="POST" action="{{ route('admin.quotes.update', $quote) }}" class="bg-navy rounded-md shadow-sm p-7">
            @csrf
            @method('PATCH')
            <h2 class="font-extrabold text-white">Update Status</h2>
            <label for="status" class="form-label !text-gold-light mt-5">Current Status</label>
            <select id="status" name="status" class="form-input">
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ $quote->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            <label for="admin_notes" class="form-label !text-gold-light mt-5">Internal Notes</label>
            <textarea id="admin_notes" name="admin_notes" rows="4" maxlength="5000" class="form-input" placeholder="Team-only notes, never sent to the customer.">{{ old('admin_notes', $quote->admin_notes) }}</textarea>
            @error('admin_notes')<p class="mt-1.5 text-sm font-bold text-red-300">{{ $message }}</p>@enderror
            <button type="submit" class="btn-gold mt-5 w-full">Save Status &amp; Notes</button>
        </form>

        <form method="POST" action="{{ route('admin.quotes.reply', $quote) }}" class="bg-white rounded-md border border-navy/10 shadow-sm p-7 space-y-4">
            @csrf
            <h2 class="font-extrabold text-navy">Reply to Customer</h2>
            <div>
                <label for="reply_subject" class="form-label">Subject</label>
                <input id="reply_subject" name="subject" type="text" required maxlength="160" value="{{ old('subject', 'Your Mandala Construction quote request') }}" class="form-input">
                @error('subject')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="reply_message" class="form-label">Message *</label>
                <textarea id="reply_message" name="message" required minlength="10" maxlength="5000" rows="6" class="form-input" placeholder="Write your reply to {{ $quote->name }}…">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-gold w-full">Send Reply Email</button>
            <p class="text-[13px] font-semibold text-navy-muted">Sending a reply marks this request as Contacted.</p>
        </form>

        <div class="bg-white rounded-md border border-navy/10 shadow-sm p-7">
            <h2 class="font-extrabold text-navy">Contact Client</h2>
            <div class="mt-4 flex flex-col gap-3">
                <a href="mailto:{{ $quote->email }}" class="btn-navy w-full">Email {{ $quote->name }}</a>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $quote->phone) }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3.5 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Call {{ $quote->phone }}</a>
                @if($quote->whatsapp_url)
                    <a href="{{ $quote->whatsapp_url }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-md bg-[#25D366] px-6 py-3.5 text-sm font-extrabold uppercase tracking-wider text-white hover:bg-[#1eb857] transition">WhatsApp Customer</a>
                @endif
            </div>
            <form method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" class="mt-5" onsubmit="return confirm('Delete this quote request permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-md border-2 border-red-300 px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-red-700 hover:bg-red-600 hover:text-white hover:border-red-600 transition">Delete Request</button>
            </form>
        </div>
    </aside>
</div>
@endsection
