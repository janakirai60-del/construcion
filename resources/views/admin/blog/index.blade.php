@extends('layouts.admin')

@section('title', 'Manage Blog Posts')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Content</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Blog Posts</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Write and publish articles for the Blog pages.</p>
    </div>
    <a href="{{ route('admin.blog.create') }}" class="btn-gold !py-3">New Post</a>
</div>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[820px]">
        <thead><tr><th>Post</th><th>Category</th><th>Author</th><th>Published</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>
                        <span class="block font-bold text-navy">{{ $post->title }}</span>
                        <span class="block text-[13px] text-navy-muted">{{ $post->published_at?->format('d M Y') ?? 'No date' }}</span>
                    </td>
                    <td class="text-navy-muted">{{ $post->category }}</td>
                    <td class="text-navy-muted">{{ $post->authorUser?->name ?? $post->author ?? '—' }}</td>
                    <td>@if($post->is_published)<span class="status-badge bg-green-100 text-green-800">Published</span>@else<span class="status-badge bg-navy/10 text-gold-dark">Draft</span>@endif</td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.blog.edit', $post) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">Edit</a>
                        @if($post->is_published)
                            <a href="{{ route('blog.show', $post) }}" target="_blank" class="font-extrabold text-navy hover:text-gold-dark text-sm ml-3">View</a>
                        @endif
                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline ml-3" onsubmit="return confirm('Delete this post permanently?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center font-semibold text-navy-muted py-10">No blog posts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $posts->links() }}</div>
@endsection
