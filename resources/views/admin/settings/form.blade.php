@extends('layouts.admin')

@section('title', 'Website Settings')

@section('content')
<span class="eyebrow">Configuration</span>
<h1 class="mt-3 text-3xl font-extrabold text-navy">Website Settings</h1>
<p class="mt-1.5 text-sm text-navy-muted font-semibold">Company details shown in the header, footer, and contact sections. Changes apply site-wide immediately.</p>

<form method="POST" action="{{ route('admin.settings.update') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @method('PUT')

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <h2 class="text-lg font-extrabold text-navy">Company</h2>
    <div class="mt-4 grid sm:grid-cols-2 gap-5">
        <div>
            <label for="company_name" class="form-label">Company Name *</label>
            <input id="company_name" name="company_name" type="text" required maxlength="120" value="{{ old('company_name', $settings['name'] ?? '') }}" class="form-input">
            @error('company_name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="tagline" class="form-label">Tagline</label>
            <input id="tagline" name="tagline" type="text" maxlength="200" value="{{ old('tagline', $settings['tagline'] ?? '') }}" class="form-input">
            @error('tagline')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="phone" class="form-label">Phone *</label>
            <input id="phone" name="phone" type="text" required maxlength="60" value="{{ old('phone', $settings['phone'] ?? '') }}" class="form-input">
            @error('phone')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="form-label">Email *</label>
            <input id="email" name="email" type="email" required maxlength="160" value="{{ old('email', $settings['email'] ?? '') }}" class="form-input">
            @error('email')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="description" class="form-label">Company Description (footer &amp; meta)</label>
            <textarea id="description" name="description" rows="2" maxlength="500" class="form-input">{{ old('description', $settings['description'] ?? '') }}</textarea>
            @error('description')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label for="address" class="form-label">Address *</label>
            <textarea id="address" name="address" required rows="2" maxlength="500" class="form-input">{{ old('address', $settings['address'] ?? '') }}</textarea>
            @error('address')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="hours" class="form-label">Opening Hours</label>
            <input id="hours" name="hours" type="text" maxlength="200" value="{{ old('hours', $settings['hours'] ?? '') }}" class="form-input">
            @error('hours')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="license" class="form-label">License Note</label>
            <input id="license" name="license" type="text" maxlength="200" value="{{ old('license', $settings['license'] ?? '') }}" class="form-input">
            @error('license')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <h2 class="mt-9 text-lg font-extrabold text-navy">Homepage Statistics</h2>
    <p class="mt-1 text-sm font-semibold text-navy-muted">Counters shown in the homepage statistics band.</p>
    <div class="mt-4 grid sm:grid-cols-2 gap-5">
        @foreach(old('stats', $settings['stats'] ?? []) as $i => $stat)
            <div class="grid grid-cols-[1fr_80px_1.4fr] gap-3">
                <div>
                    <label for="stats_{{ $i }}_value" class="form-label">Value</label>
                    <input id="stats_{{ $i }}_value" name="stats[{{ $i }}][value]" type="number" min="0" max="999999" value="{{ $stat['value'] ?? '' }}" class="form-input">
                </div>
                <div>
                    <label for="stats_{{ $i }}_suffix" class="form-label">Suffix</label>
                    <input id="stats_{{ $i }}_suffix" name="stats[{{ $i }}][suffix]" type="text" maxlength="3" value="{{ $stat['suffix'] ?? '' }}" class="form-input" placeholder="+">
                </div>
                <div>
                    <label for="stats_{{ $i }}_label" class="form-label">Label</label>
                    <input id="stats_{{ $i }}_label" name="stats[{{ $i }}][label]" type="text" maxlength="80" value="{{ $stat['label'] ?? '' }}" class="form-input">
                </div>
                @error("stats.{$i}.value")<p class="col-span-3 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                @error("stats.{$i}.label")<p class="col-span-3 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>

    <h2 class="mt-9 text-lg font-extrabold text-navy">Homepage Images</h2>
    <div class="mt-4 grid sm:grid-cols-2 gap-5">
        <div>
            <label for="hero_image" class="form-label">Hero Image URL</label>
            <input id="hero_image" name="hero_image" type="url" maxlength="800" value="{{ old('hero_image', $settings['hero_image'] ?? '') }}" class="form-input" placeholder="https://…">
            @error('hero_image')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="about_image" class="form-label">About Image URL</label>
            <input id="about_image" name="about_image" type="url" maxlength="800" value="{{ old('about_image', $settings['about_image'] ?? '') }}" class="form-input" placeholder="https://…">
            @error('about_image')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <h2 class="mt-9 text-lg font-extrabold text-navy">Social Links</h2>
    <div class="mt-4 grid sm:grid-cols-2 gap-5">
        @foreach(['facebook', 'instagram', 'linkedin', 'twitter'] as $network)
            <div>
                <label for="{{ $network }}" class="form-label capitalize">{{ $network }}</label>
                <input id="{{ $network }}" name="{{ $network }}" type="url" maxlength="300" value="{{ old($network, $settings['socials'][$network] ?? '') }}" class="form-input" placeholder="https://…">
                @error($network)<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>

    <div class="mt-9">
        <button type="submit" class="btn-gold">Save Settings</button>
    </div>
</form>
@endsection
