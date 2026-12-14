@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Portfolio</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Projects</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Manage portfolio entries shown on the Projects pages. {{ $publishedCount }} published &middot; {{ $draftCount }} draft{{ $draftCount === 1 ? '' : 's' }}.</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn-gold !py-3">New Project</a>
</div>

<form method="GET" action="{{ route('admin.projects.index') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-5 flex flex-wrap items-end gap-4">
    <div class="min-w-48 flex-1">
        <label for="q" class="form-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Title, location, client…" class="form-input !py-2.5">
    </div>
    <div>
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" class="form-input !py-2.5">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $filters['category'] === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-input !py-2.5">
            <option value="">All Statuses</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" {{ $filters['status'] === $status ? 'selected' : '' }}>{{ $status }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="published" class="form-label">Visibility</label>
        <select id="published" name="published" class="form-input !py-2.5">
            <option value="">All</option>
            <option value="1" {{ $filters['published'] === '1' ? 'selected' : '' }}>Published</option>
            <option value="0" {{ $filters['published'] === '0' ? 'selected' : '' }}>Draft</option>
        </select>
    </div>
    <button type="submit" class="btn-gold !py-2.5">Filter</button>
    @if(array_filter($filters, fn ($value) => $value !== null && $value !== ''))
        <a href="{{ route('admin.projects.index') }}" class="py-2.5 text-sm font-extrabold text-navy-muted hover:text-navy">Clear</a>
    @endif
</form>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[920px]">
        <thead><tr><th>Project</th><th>Category</th><th>Status</th><th>Visibility</th><th>Year</th><th>Created By</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse($projects as $project)
                <tr>
                    <td>
                        <span class="flex items-center gap-3">
                            <img src="{{ $project->image_url }}" alt="" class="h-11 w-16 rounded-sm object-cover border border-navy/10" loading="lazy">
                            <span>
                                <span class="block font-bold text-navy">{{ $project->title }}</span>
                                <span class="block text-[13px] text-navy-muted">{{ $project->location }} @if($project->is_featured) &middot; <span class="font-bold text-gold-dark">Featured</span> @endif</span>
                            </span>
                        </span>
                    </td>
                    <td class="text-navy-muted">{{ $project->category }}</td>
                    <td><span class="status-badge {{ $project->status === 'Ongoing' ? 'bg-navy text-white' : ($project->status === 'Completed' ? 'bg-green-100 text-green-800' : 'bg-navy/10 text-gold-dark') }}">{{ $project->status }}</span></td>
                    <td>@if($project->is_published)<span class="status-badge bg-green-100 text-green-800">Published</span>@else<span class="status-badge bg-gold/20 text-gold-dark">Draft</span>@endif</td>
                    <td class="text-navy-muted">{{ $project->year ?? '—' }}</td>
                    <td class="text-navy-muted">{{ $project->creator?->name ?? '—' }}</td>
                    <td class="text-right whitespace-nowrap">
                        @if($project->is_published)
                            <a href="{{ route('projects.show', $project) }}" class="font-extrabold text-navy hover:text-gold-dark text-sm">View</a>
                        @endif
                        <a href="{{ route('admin.projects.edit', $project) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm ml-3">Edit</a>
                        <form method="POST" action="{{ route('admin.projects.publish', $project) }}" class="inline ml-3">
                            @csrf @method('PATCH')
                            <button type="submit" class="font-extrabold text-sm {{ $project->is_published ? 'text-navy-muted hover:text-navy' : 'text-green-700 hover:text-green-900' }}">{{ $project->is_published ? 'Unpublish' : 'Publish' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline ml-3" onsubmit="return confirm('Delete this project permanently?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center font-semibold text-navy-muted py-10">No projects found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
