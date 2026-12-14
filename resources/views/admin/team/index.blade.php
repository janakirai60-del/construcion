@extends('layouts.admin')

@section('title', 'Manage Team')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Content</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Team Members</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">People shown on the public team page.</p>
    </div>
    <a href="{{ route('admin.team.create') }}" class="btn-gold !py-3">Add Member</a>
</div>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[720px]">
        <thead><tr><th>Member</th><th>Role</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse($members as $member)
                <tr>
                    <td>
                        <span class="flex items-center gap-3">
                            <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="h-11 w-11 rounded-full object-cover border border-navy/10" loading="lazy">
                            <span class="font-bold text-navy">{{ $member->name }}</span>
                        </span>
                    </td>
                    <td class="text-navy-muted">{{ $member->role }}</td>
                    <td class="text-navy-muted">{{ $member->sort_order }}</td>
                    <td>@if($member->is_active)<span class="status-badge bg-green-100 text-green-800">Active</span>@else<span class="status-badge bg-navy/10 text-gold-dark">Hidden</span>@endif</td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.team.edit', $member) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.team.destroy', $member) }}" class="inline ml-3" onsubmit="return confirm('Delete this team member?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center font-semibold text-navy-muted py-10">No team members yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $members->links() }}</div>
@endsection
