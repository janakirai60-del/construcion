@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')
<a href="{{ route('admin.testimonials.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Testimonials</a>
<h1 class="mt-4 text-3xl font-extrabold text-navy">{{ $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial' }}</h1>

<form method="POST" enctype="multipart/form-data" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @if($testimonial->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="name" class="form-label">Client Name *</label>
            <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $testimonial->name) }}" class="form-input">
            @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="role" class="form-label">Role / Company</label>
            <input id="role" name="role" type="text" maxlength="160" value="{{ old('role', $testimonial->role) }}" class="form-input" placeholder="e.g. Facilities Director, Acme Ltd">
            @error('role')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="content" class="form-label">Testimonial *</label>
            <textarea id="content" name="content" required rows="4" maxlength="3000" class="form-input">{{ old('content', $testimonial->content) }}</textarea>
            @error('content')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="rating" class="form-label">Rating *</label>
            <select id="rating" name="rating" required class="form-input">
                @for($stars = 5; $stars >= 1; $stars--)
                    <option value="{{ $stars }}" {{ old('rating', $testimonial->rating ?? 5) == $stars ? 'selected' : '' }}>{{ $stars }} star{{ $stars > 1 ? 's' : '' }}</option>
                @endfor
            </select>
            @error('rating')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="form-input">
            @error('sort_order')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="avatar" class="form-label">Avatar URL</label>
            <input id="avatar" name="avatar" type="url" maxlength="500" value="{{ old('avatar', $testimonial->avatar) }}" class="form-input" placeholder="https://…">
            @error('avatar')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="image_upload" class="form-label">…or Upload Avatar (JPG, PNG, WebP — max 2MB)</label>
            <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
            @error('image_upload')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            @if($testimonial->exists && $testimonial->avatar)<p class="mt-1.5 text-sm font-semibold text-navy-muted">Current avatar will be replaced by the upload.</p>@endif
        </div>
        <label class="flex items-center gap-2.5 font-bold text-navy cursor-pointer sm:col-span-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->exists ? $testimonial->is_active : true)) class="h-4 w-4 accent-[#F5B301]"> Active (visible on website)
        </label>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn-gold">{{ $testimonial->exists ? 'Update Testimonial' : 'Add Testimonial' }}</button>
        <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Cancel</a>
    </div>
</form>
@endsection
