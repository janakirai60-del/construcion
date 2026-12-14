@extends('layouts.admin')

@section('title', 'Users and Roles')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Access Control</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Users &amp; Roles</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Super administrators only. <strong>Super Admin</strong> manages everything including accounts; <strong>Administrator</strong> manages content and enquiries; <strong>Editor</strong> manages blog posts.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-gold !py-3">New User</a>
</div>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[720px]">
        <thead><tr><th>User</th><th>Role</th><th>Blog Posts</th><th>Created</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <span class="block font-bold text-navy">{{ $user->name }} @if($user->is(auth()->user())) <span class="text-gold-dark">(You)</span> @endif</span>
                        <span class="block text-[13px] text-navy-muted">{{ $user->email }}</span>
                    </td>
                    <td><span class="status-badge {{ $user->isSuperAdmin() ? 'bg-gold text-navy' : 'bg-navy text-white' }}">{{ $user->role->label() }}</span></td>
                    <td class="text-navy-muted">{{ $user->blogPosts()->count() }}</td>
                    <td class="text-navy-muted">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.users.edit', $user) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">Edit</a>
                        @unless($user->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline ml-3" onsubmit="return confirm('Delete this user permanently?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center font-semibold text-navy-muted py-10">No users yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $users->links() }}</div>
@endsection
