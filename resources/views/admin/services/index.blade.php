@extends('layouts.admin')

@section('title', 'Manage Services')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Content</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Services</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Create and edit the services shown across the website.</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn-gold !py-3">New Service</a>
</div>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[720px]">
        <thead><tr><th>Service</th><th>Slug</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td>
                        <span class="block font-bold text-navy">{{ $service->name }}</span>
                        <span class="block text-[13px] text-navy-muted">{{ \Illuminate\Support\Str::limit($service->short_description, 70) }}</span>
                    </td>
                    <td class="text-navy-muted">{{ $service->slug }}</td>
                    <td class="text-navy-muted">{{ $service->sort_order }}</td>
                    <td>@if($service->is_active)<span class="status-badge bg-green-100 text-green-800">Active</span>@else<span class="status-badge bg-navy/10 text-gold-dark">Hidden</span>@endif</td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.services.edit', $service) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline ml-3" onsubmit="return confirm('Delete this service permanently?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center font-semibold text-navy-muted py-10">No services yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $services->links() }}</div>
@endsection
