@extends('layouts.admin')

@section('title', $galleryImage->exists ? 'Edit Gallery Image' : 'Add Gallery Image')

@section('content')
<a href="{{ route('admin.gallery.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Gallery Images</a>
<h1 class="mt-4 text-3xl font-extrabold text-navy">{{ $galleryImage->exists ? 'Edit Gallery Image' : 'Add Gallery Image' }}</h1>

<form method="POST" enctype="multipart/form-data" action="{{ $galleryImage->exists ? route('admin.gallery.update', $galleryImage) : route('admin.gallery.store') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @if($galleryImage->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="title" class="form-label">Title *</label>
            <input id="title" name="title" type="text" required maxlength="160" value="{{ old('title', $galleryImage->title) }}" class="form-input">
            @error('title')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category" class="form-label">Category *</label>
            <input id="category" name="category" type="text" required maxlength="80" list="gallery-category-list" value="{{ old('category', $galleryImage->category) }}" class="form-input">
            <datalist id="gallery-category-list">
                @foreach($categories as $cat)<option value="{{ $cat }}">@endforeach
            </datalist>
            @error('category')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="image" class="form-label">Image URL</label>
            <input id="image" name="image" type="url" maxlength="500" value="{{ old('image', $galleryImage->image) }}" class="form-input" placeholder="https://…">
            @error('image')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="image_upload" class="form-label">…or Upload Image (JPG, PNG, WebP — max 2MB) *</label>
            <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
            @error('image_upload')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            @if($galleryImage->exists && $galleryImage->image)<p class="mt-1.5 text-sm font-semibold text-navy-muted">Current image will be replaced by the upload.</p>@endif
        </div>
        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $galleryImage->sort_order ?? 0) }}" class="form-input">
            @error('sort_order')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-end gap-2.5 pb-3 font-bold text-navy cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $galleryImage->exists ? $galleryImage->is_active : true)) class="h-4 w-4 accent-[#F5B301]"> Active (visible on website)
        </label>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn-gold">{{ $galleryImage->exists ? 'Update Image' : 'Add Image' }}</button>
        <a href="{{ route('admin.gallery.index') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Cancel</a>
    </div>
</form>
@endsection
