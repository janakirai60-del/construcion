@extends('layouts.admin')

@section('title', 'Manage Gallery')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Content</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Gallery</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Upload or link images shown on the public gallery page.</p>
    </div>
    <a href="{{ route('admin.gallery.create') }}" class="btn-gold !py-3">Add Image</a>
</div>

<div class="mt-7 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($images as $image)
        <article class="bg-white rounded-md border border-navy/10 shadow-sm overflow-hidden">
            <img src="{{ $image->image_url }}" alt="{{ $image->title }}" class="h-44 w-full object-cover" loading="lazy">
            <div class="p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-navy">{{ $image->title }}</h2>
                        <p class="text-sm font-semibold text-navy-muted">{{ $image->category }}</p>
                    </div>
                    @if($image->is_active)<span class="status-badge bg-green-100 text-green-800">Active</span>@else<span class="status-badge bg-navy/10 text-gold-dark">Hidden</span>@endif
                </div>
                <div class="mt-4 flex items-center gap-4">
                    <a href="{{ route('admin.gallery.edit', $image) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}" onsubmit="return confirm('Delete this gallery image?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <p class="sm:col-span-2 lg:col-span-3 text-center font-semibold text-navy-muted py-10">No gallery images yet.</p>
    @endforelse
</div>
<div class="mt-6">{{ $images->links() }}</div>
@endsection
