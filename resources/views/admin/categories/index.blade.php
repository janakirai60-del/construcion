@extends('layouts.admin')

@section('title', 'Manage Categories')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Content</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Categories</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Manage project, blog, and gallery categories used across the website.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn-gold !py-3">New Category</a>
</div>

<div class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm overflow-x-auto">
    <table class="admin-table w-full min-w-[720px]">
        <thead><tr><th>Name</th><th>Slug</th><th>Type</th><th>Order</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td class="font-bold text-navy">{{ $category->name }}</td>
                    <td class="text-navy-muted">{{ $category->slug }}</td>
                    <td><span class="status-badge bg-navy/10 text-gold-dark capitalize">{{ $category->type }}</span></td>
                    <td class="text-navy-muted">{{ $category->sort_order }}</td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline ml-3" onsubmit="return confirm('Delete this category? Existing content keeps its category name.');">
                            @csrf @method('DELETE')
                            <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center font-semibold text-navy-muted py-10">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $categories->links() }}</div>
@endsection
