@extends('layouts.admin')

@section('title', $managedUser->exists ? 'Edit User' : 'New User')

@section('content')
<a href="{{ route('admin.users.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">&larr; All Users</a>
<h1 class="mt-4 text-3xl font-extrabold text-navy">{{ $managedUser->exists ? 'Edit User' : 'New User' }}</h1>

<form method="POST" action="{{ $managedUser->exists ? route('admin.users.update', $managedUser) : route('admin.users.store') }}" class="mt-7 bg-white rounded-md border border-navy/10 shadow-sm p-7 sm:p-9 max-w-3xl">
    @csrf
    @if($managedUser->exists) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
    @endif

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label for="name" class="form-label">Full Name *</label>
            <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $managedUser->name) }}" class="form-input">
            @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="form-label">Email Address *</label>
            <input id="email" name="email" type="email" required maxlength="160" value="{{ old('email', $managedUser->email) }}" class="form-input">
            @error('email')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="form-label">Password {{ $managedUser->exists ? '(leave blank to keep current)' : '*' }}</label>
            <input id="password" name="password" type="password" @unless($managedUser->exists) required @endunless autocomplete="new-password" class="form-input">
            @error('password')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="form-input">
        </div>
        <div class="sm:col-span-2">
            <label for="role" class="form-label">Role *</label>
            <select id="role" name="role" required class="form-input">
                @foreach($roles as $role)
                    <option value="{{ $role->value }}" {{ old('role', $managedUser->exists ? $managedUser->role->value : 'admin') === $role->value ? 'selected' : '' }}>
                        {{ $role->label() }} — {{ implode(', ', $role->permissions()) === '*' ? 'all permissions' : implode(', ', $role->permissions()) }}
                    </option>
                @endforeach
            </select>
            @error('role')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <button type="submit" class="btn-gold">{{ $managedUser->exists ? 'Update User' : 'Create User' }}</button>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-md border-2 border-navy px-6 py-3 text-sm font-extrabold uppercase tracking-wider text-navy hover:bg-navy hover:text-white transition">Cancel</a>
    </div>
</form>
@endsection
