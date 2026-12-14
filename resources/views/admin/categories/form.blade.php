@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'New Category')

@section('content')
<a href="{{ route('admin.categories.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Categories</a>
<h1 class="mt-4 text-3xl font-extrabold text-navy">{{ $category->exists ? 'Edit Category' : 'New Category' }}</h1>

<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @if($category->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="name" class="form-label">Name *</label>
            <input id="name" name="name" type="text" required maxlength="80" value="{{ old('name', $category->name) }}" class="form-input" placeholder="e.g. Commercial">
            @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug" class="form-label">Slug</label>
            <input id="slug" name="slug" type="text" maxlength="100" value="{{ old('slug', $category->slug) }}" class="form-input" placeholder="Auto-generated from name if blank">
            @error('slug')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="type" class="form-label">Type *</label>
            <select id="type" name="type" required class="form-input">
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ old('type', $category->type ?? 'project') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            @error('type')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-input">
            @error('sort_order')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="3" maxlength="300" class="form-input">{{ old('description', $category->description) }}</textarea>
            @error('description')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn-gold">{{ $category->exists ? 'Update Category' : 'Create Category' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Cancel</a>
    </div>
</form>
@endsection
