<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.seo-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-white text-navy antialiased">
    @include('partials.header')

    <main>
        @if(session('success'))
            <div class="bg-navy-dark">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-3">
                    <p class="flex items-center gap-2 text-sm font-bold text-gold-light">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')

    <button type="button" data-back-top class="hidden fixed bottom-6 right-6 z-50 h-12 w-12 items-center justify-center rounded-full bg-gold text-navy shadow-xl transition hover:bg-gold-dark flex" aria-label="Back to top">
        <svg class="h-5 w-5 mx-auto" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75L12 8.25l7.5 7.5"/></svg>
    </button>
</body>
</html>
