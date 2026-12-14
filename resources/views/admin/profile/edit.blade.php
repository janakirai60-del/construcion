@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')
<span class="eyebrow">Account</span>
<h1 class="mt-3 text-3xl font-extrabold text-navy">My Profile</h1>
<p class="mt-1.5 text-sm text-navy-muted font-semibold">Update your name, email, avatar, and password. Role: <span class="font-bold text-navy">{{ $user->role->label() }}</span></p>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9">
    @csrf
    @method('PUT')

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="flex items-center gap-5">
        @if($user->avatar_url)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-full object-cover border-2 border-gold">
        @else
            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-navy text-xl font-extrabold text-white border-2 border-gold">{{ $user->initials }}</span>
        @endif
        <div>
            <label for="avatar_upload" class="form-label">Profile Photo (JPG, PNG, WebP — max 2MB)</label>
            <input id="avatar_upload" name="avatar_upload" type="file" accept="image/jpeg,image/png,image/webp" class="form-input max-w-sm">
            @error('avatar_upload')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-7 grid sm:grid-cols-2 gap-5">
        <div>
            <label for="name" class="form-label">Name *</label>
            <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $user->name) }}" class="form-input">
            @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="form-label">Email *</label>
            <input id="email" name="email" type="email" required maxlength="160" value="{{ old('email', $user->email) }}" class="form-input">
            @error('email')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="form-label">New Password (leave blank to keep)</label>
            <input id="password" name="password" type="password" minlength="12" autocomplete="new-password" class="form-input" placeholder="Min. 12 characters, mixed case &amp; a number">
            @error('password')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="form-input">
        </div>
    </div>

    <div class="mt-8">
        <button type="submit" class="btn-gold">Save Profile</button>
    </div>
</form>
@endsection
