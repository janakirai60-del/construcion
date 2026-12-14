@extends('layouts.admin')

@section('title', 'Message Details')

@section('content')
<a href="{{ route('admin.messages.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Messages</a>

<div class="mt-5 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-navy">{{ $message->subject }}</h1>
            <p class="mt-2 text-sm text-navy-muted font-semibold">
                From <span class="text-navy font-bold">{{ $message->name }}</span> &lt;{{ $message->email }}&gt;
                @if($message->phone) &middot; {{ $message->phone }} @endif
                &middot; {{ $message->created_at->format('d F Y, H:i') }}
            </p>
        </div>
        <span class="status-badge {{ $message->has_reply ? 'bg-green-100 text-green-800' : ($message->is_read ? 'bg-navy/10 text-gold-dark' : 'bg-gold text-navy') }}">{{ $message->has_reply ? 'Replied '.$message->last_replied_at?->format('d M Y') : ($message->is_read ? 'Read' : 'New') }}</span>
    </div>
    <div class="gold-rule mt-6"></div>
    <p class="mt-6 leading-relaxed text-navy/85 whitespace-pre-line">{{ $message->message }}</p>

    <div class="mt-9 grid lg:grid-cols-2 gap-6 border-t border-navy/10 pt-7 items-start">
        <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="space-y-4">
            @csrf
            <h2 class="font-extrabold text-navy">Reply by Email</h2>
            <div>
                <label for="subject" class="form-label">Subject</label>
                <input id="subject" name="subject" type="text" required maxlength="160" value="{{ old('subject', 'Re: '.$message->subject) }}" class="form-input">
                @error('subject')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="reply_message" class="form-label">Message *</label>
                <textarea id="reply_message" name="message" required minlength="10" maxlength="5000" rows="6" class="form-input" placeholder="Write your reply to {{ $message->name }}…">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-gold !py-3">Send Reply</button>
        </form>

        <div class="space-y-5">
            <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <h2 class="font-extrabold text-navy">Internal Notes</h2>
                <textarea name="admin_notes" rows="4" maxlength="5000" class="form-input" placeholder="Notes for the team only — never sent to the customer.">{{ old('admin_notes', $message->admin_notes) }}</textarea>
                @error('admin_notes')<p class="text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                <button type="submit" class="btn-navy !py-2.5">Save Notes</button>
            </form>
            <div class="flex flex-wrap gap-3">
                @if($message->whatsapp_url)
                    <a href="{{ $message->whatsapp_url }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-md bg-[#25D366] px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-white hover:bg-[#1eb857] transition">WhatsApp Customer</a>
                @endif
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone ?? '') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Call</a>
            </div>
        </div>
    </div>

    <div class="mt-9 border-t border-navy/10 pt-7">
        <a href="mailto:{{ $message->email }}?subject={{ urlencode('Re: '.$message->subject) }}" class="btn-gold !py-3">Reply by Email</a>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center justify-center rounded-md border-2 border-red-300 px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-red-700 hover:bg-red-600 hover:text-white hover:border-red-600 transition">Delete Message</button>
        </form>
    </div>
</div>
@endsection
