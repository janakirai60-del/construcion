<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#70101D">
    <title>Admin Login | Mandala Construction</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-navy-dark text-navy antialiased min-h-screen flex items-center justify-center px-4 py-10 blueprint-bg">
    <div class="w-full max-w-md">
        <div class="text-center mb-7">
            <span class="inline-flex h-16 w-16 items-center justify-center bg-navy rounded-sm border border-white/15">
                <svg class="h-10 w-10" viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="4" y="4" width="32" height="32" stroke="#F5B301" stroke-width="2"/><rect x="10" y="10" width="20" height="20" stroke="#F5B301" stroke-width="1.4" transform="rotate(45 20 20)"/><path d="M13 27V15l7 7 7-7v12" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <h1 class="mt-4 text-2xl font-extrabold text-white tracking-wide uppercase">Mandala <span class="text-gold">Admin</span></h1>
            <p class="mt-1 text-sm text-white/70 font-semibold">Sign in to manage messages and quote requests.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="bg-white rounded-md shadow-2xl p-8">
            @csrf
            @if($errors->any())
                <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-bold text-red-800">{{ $errors->first() }}</div>
            @endif
            <div>
                <label for="email" class="form-label">Email Address</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" placeholder="admin@mandalaconstruction.com" class="form-input">
            </div>
            <div class="mt-5">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" required placeholder="Your password" class="form-input">
            </div>
            <label class="mt-5 flex items-center gap-2.5 text-sm font-bold text-navy/80 cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-navy/30 accent-[#F5B301]"> Remember me
            </label>
            <button type="submit" class="btn-gold mt-6 w-full">Sign In</button>
        </form>
        <p class="mt-5 text-center text-sm"><a href="{{ route('home') }}" class="font-bold text-gold-light hover:text-white transition">&larr; Back to Website</a></p>
    </div>
</body>
</html>
