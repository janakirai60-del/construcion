<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.seo-head')
    @vite(['resources/css/homepage.scss', 'resources/js/homepage.js'])
</head>
<body>
    @include('partials.bootstrap-header')

    <main>
        @if(session('success'))
            <div class="bg-navy-dark">
                <div class="container py-2">
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-0 py-2 border-0" role="alert">
                        <svg class="flex-shrink-0" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="fw-bold">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.bootstrap-footer')

    <button type="button" data-back-top id="backTop" class="btn btn-gold p-0" aria-label="Back to top">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75L12 8.25l7.5 7.5"/></svg>
    </button>
</body>
</html>
