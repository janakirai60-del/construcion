@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Service' : 'New Service')

@section('content')
<a href="{{ route('admin.services.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Services</a>
<h1 class="mt-4 text-3xl font-extrabold text-navy">{{ $service->exists ? 'Edit Service' : 'New Service' }}</h1>

<form method="POST" enctype="multipart/form-data" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @if($service->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="name" class="form-label">Service Name *</label>
            <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $service->name) }}" class="form-input" placeholder="e.g. General Contracting">
            @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug" class="form-label">Slug</label>
            <input id="slug" name="slug" type="text" maxlength="160" value="{{ old('slug', $service->slug) }}" class="form-input" placeholder="Auto-generated from name if blank">
            @error('slug')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="short_description" class="form-label">Short Description *</label>
            <textarea id="short_description" name="short_description" required maxlength="500" rows="2" class="form-input">{{ old('short_description', $service->short_description) }}</textarea>
            @error('short_description')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="description" class="form-label">Full Description</label>
            <textarea id="description" name="description" rows="6" class="form-input">{{ old('description', $service->description) }}</textarea>
            @error('description')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="icon" class="form-label">Icon</label>
            <select id="icon" name="icon" class="form-input">
                @foreach(['building' => 'Building', 'drafting' => 'Drafting', 'tools' => 'Tools', 'crane' => 'Crane', 'interior' => 'Interior', 'clipboard' => 'Clipboard'] as $value => $label)
                    <option value="{{ $value }}" {{ old('icon', $service->icon) === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('icon')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="form-input">
            @error('sort_order')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="image" class="form-label">Image URL</label>
            <input id="image" name="image" type="url" maxlength="500" value="{{ old('image', $service->image) }}" class="form-input" placeholder="https://…">
            @error('image')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="image_upload" class="form-label">…or Upload Image (JPG, PNG, WebP — max 2MB)</label>
            <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
            @error('image_upload')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            @if($service->exists && $service->image)<p class="mt-1.5 text-sm font-semibold text-navy-muted">Current image will be replaced by the upload.</p>@endif
        </div>
        <div class="sm:col-span-2">
            <label for="features_text" class="form-label">Features (one per line)</label>
            <textarea id="features_text" name="features_text" rows="5" class="form-input" placeholder="Permit-ready drawings&#10;3D visualisations">{{ old('features_text', implode("\n", $service->features ?? [])) }}</textarea>
            @error('features')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2.5 font-bold text-navy cursor-pointer sm:col-span-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->exists ? $service->is_active : true)) class="h-4 w-4 accent-[#F5B301]"> Active (visible on website)
        </label>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn-gold">{{ $service->exists ? 'Update Service' : 'Create Service' }}</button>
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Cancel</a>
    </div>
</form>
@endsection
