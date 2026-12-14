@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Blog Post' : 'New Blog Post')

@section('content')
<a href="{{ route('admin.blog.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Blog Posts</a>
<h1 class="mt-4 text-3xl font-extrabold text-navy">{{ $post->exists ? 'Edit Blog Post' : 'New Blog Post' }}</h1>

<form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @if($post->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="grid sm:grid-cols-2 gap-5">
        <div class="sm:col-span-2">
            <label for="title" class="form-label">Title *</label>
            <input id="title" name="title" type="text" required maxlength="200" value="{{ old('title', $post->title) }}" class="form-input">
            @error('title')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug" class="form-label">Slug</label>
            <input id="slug" name="slug" type="text" maxlength="220" value="{{ old('slug', $post->slug) }}" class="form-input" placeholder="Auto-generated from title if blank">
            @error('slug')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category" class="form-label">Category *</label>
            <input id="category" name="category" type="text" required maxlength="80" list="blog-category-list" value="{{ old('category', $post->category ?? 'Insights') }}" class="form-input">
            <datalist id="blog-category-list">
                <option value="Guides"><option value="Insights"><option value="Sustainability"><option value="Company News">
            </datalist>
            @error('category')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="user_id" class="form-label">Author Account</label>
            <select id="user_id" name="user_id" class="form-input">
                <option value="">Current user ({{ auth()->user()->name }})</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id', $post->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            @error('user_id')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="author" class="form-label">Display Author Name</label>
            <input id="author" name="author" type="text" maxlength="120" value="{{ old('author', $post->author) }}" class="form-input" placeholder="Defaults to the account name">
            @error('author')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="published_at" class="form-label">Publish Date</label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="form-input">
            @error('published_at')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="image" class="form-label">Cover Image URL</label>
            <input id="image" name="image" type="url" maxlength="500" value="{{ old('image', $post->image) }}" class="form-input" placeholder="https://…">
            @error('image')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="image_upload" class="form-label">…or Upload Cover Image (JPG, PNG, WebP — max 2MB)</label>
            <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
            @error('image_upload')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            @if($post->exists && $post->image)<p class="mt-1.5 text-sm font-semibold text-navy-muted">Current cover will be replaced by the upload.</p>@endif
        </div>
        <div class="sm:col-span-2">
            <label for="excerpt" class="form-label">Excerpt *</label>
            <textarea id="excerpt" name="excerpt" required maxlength="400" rows="2" class="form-input">{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="content" class="form-label">Content * (blank line between paragraphs)</label>
            <textarea id="content" name="content" required rows="14" class="form-input" style="line-height: 1.7;">{{ old('content', $post->content) }}</textarea>
            @error('content')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2.5 font-bold text-navy cursor-pointer sm:col-span-2">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->exists ? $post->is_published : false)) class="h-4 w-4 accent-[#F5B301]"> Published (visible on the public blog)
        </label>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn-gold">{{ $post->exists ? 'Update Post' : 'Create Post' }}</button>
        <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Cancel</a>
    </div>
</form>
@endsection
