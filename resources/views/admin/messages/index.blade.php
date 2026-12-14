@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<h1 class="text-3xl font-extrabold text-navy">Contact Messages</h1>
<p class="mt-1.5 text-sm text-navy-muted font-semibold">Messages submitted through the public contact form. {{ $unreadCount }} unread.</p>

<form method="GET" action="{{ route('admin.messages.index') }}" class="mt-6 flex flex-wrap items-end gap-3">
    <div class="min-w-48 flex-1">
        <label for="q" class="form-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Name, email, subject…" class="form-input !py-2.5">
    </div>
    <div>
        <label for="read" class="form-label">Status</label>
        <select id="read" name="read" class="form-input !py-2.5">
            <option value="">All</option>
            <option value="0" {{ ($filters['read'] ?? null) === '0' ? 'selected' : '' }}>Unread</option>
            <option value="1" {{ ($filters['read'] ?? null) === '1' ? 'selected' : '' }}>Read</option>
        </select>
    </div>
    <button type="submit" class="btn-gold !py-2.5">Filter</button>
</form>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[720px]">
        <thead>
            <tr><th>From</th><th>Subject</th><th>Received</th><th>Status</th><th class="text-right">Action</th></tr>
        </thead>
        <tbody>
            @forelse($messages as $message)
                <tr>
                    <td>
                        <span class="block font-bold text-navy">{{ $message->name }}</span>
                        <span class="block text-[13px] text-navy-muted">{{ $message->email }}</span>
                    </td>
                    <td class="font-semibold text-navy/85">{{ $message->subject }}</td>
                    <td class="whitespace-nowrap text-navy-muted">{{ $message->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        @if($message->has_reply)
                            <span class="status-badge bg-green-100 text-green-800">Replied</span>
                        @elseif($message->is_read)
                            <span class="status-badge bg-navy/10 text-gold-dark">Read</span>
                        @else
                            <span class="status-badge bg-gold text-navy">New</span>
                        @endif
                    </td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.messages.show', $message) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center font-semibold text-navy-muted py-10">No messages received yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $messages->links() }}</div>
@endsection
