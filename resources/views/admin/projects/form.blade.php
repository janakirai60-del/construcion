@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'New Project')

@section('content')
<a href="{{ route('admin.projects.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Projects</a>
<h1 class="mt-4 text-3xl font-extrabold text-navy">{{ $project->exists ? 'Edit Project' : 'New Project' }}</h1>

<form method="POST" enctype="multipart/form-data" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @if($project->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="title" class="form-label">Project Title *</label>
            <input id="title" name="title" type="text" required maxlength="160" value="{{ old('title', $project->title) }}" class="form-input">
            @error('title')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="slug" class="form-label">Slug</label>
            <input id="slug" name="slug" type="text" maxlength="180" value="{{ old('slug', $project->slug) }}" class="form-input" placeholder="Auto-generated from title if blank">
            @error('slug')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category" class="form-label">Category *</label>
            <input id="category" name="category" type="text" required maxlength="80" list="category-list" value="{{ old('category', $project->category) }}" class="form-input" placeholder="Commercial, Residential, Industrial, Public…">
            <datalist id="category-list">
                @foreach($categories ?? [] as $cat)<option value="{{ $cat }}">@endforeach
            </datalist>
            @error('category')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="status" class="form-label">Status *</label>
            <select id="status" name="status" required class="form-input">
                @foreach(\App\Models\Project::STATUSES as $status)
                    <option value="{{ $status }}" {{ old('status', $project->status ?? 'Completed') === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="start_date" class="form-label">Start Date</label>
            <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" class="form-input">
            @error('start_date')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="completion_date" class="form-label">Completion Date</label>
            <input id="completion_date" name="completion_date" type="date" value="{{ old('completion_date', $project->completion_date?->format('Y-m-d')) }}" class="form-input">
            @error('completion_date')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="location" class="form-label">Location</label>
            <input id="location" name="location" type="text" maxlength="160" value="{{ old('location', $project->location) }}" class="form-input">
            @error('location')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="client" class="form-label">Client</label>
            <input id="client" name="client" type="text" maxlength="160" value="{{ old('client', $project->client) }}" class="form-input">
            @error('client')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <label for="year" class="form-label">Year</label>
                <input id="year" name="year" type="number" min="1900" max="2100" value="{{ old('year', $project->year) }}" class="form-input">
                @error('year')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="budget_display" class="form-label">Value</label>
                <input id="budget_display" name="budget_display" type="text" maxlength="60" value="{{ old('budget_display', $project->budget_display) }}" class="form-input" placeholder="$12.4M">
                @error('budget_display')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="area_display" class="form-label">Area</label>
                <input id="area_display" name="area_display" type="text" maxlength="60" value="{{ old('area_display', $project->area_display) }}" class="form-input" placeholder="85,000 sq ft">
                @error('area_display')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="form-input">
            @error('sort_order')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="6" class="form-input">{{ old('description', $project->description) }}</textarea>
            @error('description')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="image" class="form-label">Main Image URL</label>
            <input id="image" name="image" type="url" maxlength="500" value="{{ old('image', $project->image) }}" class="form-input" placeholder="https://…">
            @error('image')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="image_upload" class="form-label">…or Upload Image (JPG, PNG, WebP — max 2MB)</label>
            <input id="image_upload" name="image_upload" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
            @error('image_upload')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            @if($project->exists && $project->image)<p class="mt-1.5 text-sm font-semibold text-navy-muted">Current image will be replaced by the upload.</p>@endif
        </div>
        <div class="sm:col-span-2">
            <label for="gallery_uploads" class="form-label">Upload Gallery Images (multiple — JPG, PNG, WebP, max 2MB each, up to 10)</label>
            <input id="gallery_uploads" name="gallery_uploads[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="form-input">
            @error('gallery_uploads')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            @error('gallery_uploads.*')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        @if($project->exists && !empty($project->gallery))
            <div class="sm:col-span-2">
                <span class="form-label">Current Gallery</span>
                <div class="mt-2 flex flex-wrap gap-4">
                    @foreach($project->gallery as $galleryImage)
                        <label class="block cursor-pointer">
                            <input type="hidden" name="gallery_existing[]" value="{{ $galleryImage }}">
                            <img src="{{ \App\Services\ImageUploadService::url($galleryImage) }}" alt="" class="h-20 w-28 rounded-md object-cover border border-navy/10" loading="lazy">
                            <span class="mt-1.5 flex items-center gap-1.5 text-[13px] font-bold text-red-600">
                                <input type="checkbox" name="gallery_remove[]" value="{{ $galleryImage }}" class="h-4 w-4 accent-red-600"> Remove
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="sm:col-span-2">
            <label for="gallery_text" class="form-label">Gallery Image URLs (one per line)</label>
            <textarea id="gallery_text" name="gallery_text" rows="4" class="form-input" placeholder="https://…">{{ old('gallery_text', implode("\n", collect($project->gallery ?? [])->filter(fn ($path) => str_starts_with($path, 'http'))->all())) }}</textarea>
            @error('gallery')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            @error('gallery.*')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            <p class="mt-1.5 text-sm font-semibold text-navy-muted">Uploaded images above are added to these URLs. Existing uploaded images are kept unless ticked for removal.</p>
        </div>
        <div class="flex flex-wrap gap-x-8 gap-y-3 sm:col-span-2">
            <label class="flex items-center gap-2.5 font-bold text-navy cursor-pointer">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->exists ? $project->is_published : true)) class="h-4 w-4 accent-[#F5B301]"> Published (visible on the public website)
            </label>
            <label class="flex items-center gap-2.5 font-bold text-navy cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) class="h-4 w-4 accent-[#F5B301]"> Featured project (shown on homepage)
            </label>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn-gold">{{ $project->exists ? 'Update Project' : 'Create Project' }}</button>
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Cancel</a>
    </div>
</form>
@endsection
