@extends('layouts.admin')

@section('title', 'Quote Requests')

@section('content')
<h1 class="text-3xl font-extrabold text-navy">Quote Requests</h1>
<p class="mt-1.5 text-sm text-navy-muted font-semibold">Estimate requests submitted through the public quote form. {{ $newCount }} awaiting review.</p>

<form method="GET" action="{{ route('admin.quotes.index') }}" class="mt-6 flex flex-wrap items-end gap-3">
    <div class="min-w-48 flex-1">
        <label for="q" class="form-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Name, email, phone, location…" class="form-input !py-2.5">
    </div>
    <div>
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-input !py-2.5">
            <option value="">All Statuses</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" {{ ($filters['status'] ?? null) === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn-gold !py-2.5">Filter</button>
</form>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[820px]">
        <thead>
            <tr><th>Client</th><th>Service</th><th>Budget</th><th>Location</th><th>Received</th><th>Status</th><th class="text-right">Action</th></tr>
        </thead>
        <tbody>
            @forelse($quotes as $quote)
                <tr>
                    <td>
                        <span class="block font-bold text-navy">{{ $quote->name }}</span>
                        <span class="block text-[13px] text-navy-muted">{{ $quote->email }}</span>
                    </td>
                    <td class="font-semibold text-navy/85">{{ $quote->service_type }}</td>
                    <td class="text-navy-muted">{{ $quote->budget_range ?? '—' }}</td>
                    <td class="text-navy-muted">{{ $quote->location ?? '—' }}</td>
                    <td class="whitespace-nowrap text-navy-muted">{{ $quote->created_at->format('d M Y') }}</td>
                    <td><span class="status-badge {{ $quote->status === 'New' ? 'bg-gold text-navy' : 'bg-navy text-white' }}">{{ $quote->status }}</span></td>
                    <td class="text-right whitespace-nowrap"><a href="{{ route('admin.quotes.show', $quote) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">View</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center font-semibold text-navy-muted py-10">No quote requests yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $quotes->links() }}</div>
@endsection
