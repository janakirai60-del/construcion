<div class="bg-navy-dark text-white/85 text-[13px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-2">
            <div class="flex flex-wrap items-center gap-x-6 gap-y-1">
                <a href="{{ config('mandala.phone_href') }}" class="inline-flex items-center gap-1.5 hover:text-gold-light transition">
                    <svg class="h-3.5 w-3.5 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    {{ config('mandala.phone') }}
                </a>
                <a href="{{ config('mandala.email_href') }}" class="hidden sm:inline-flex items-center gap-1.5 hover:text-gold-light transition">
                    <svg class="h-3.5 w-3.5 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    {{ config('mandala.email') }}
                </a>
                <span class="hidden lg:inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ config('mandala.hours') }}
                </span>
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden md:inline text-gold-light font-bold tracking-wide">{{ config('mandala.license') }}</span>
                <a href="{{ route('admin.login') }}" class="font-bold text-gold-light hover:text-white transition">Admin Login</a>
            </div>
        </div>
    </div>
</div>

<header data-site-header class="sticky top-0 z-40 bg-white transition-shadow">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-[76px] items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0" aria-label="Mandala Construction home">
                <span class="relative flex h-12 w-12 items-center justify-center bg-navy rounded-sm">
                    <svg class="h-8 w-8" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <rect x="4" y="4" width="32" height="32" stroke="#F5B301" stroke-width="2"/>
                        <rect x="10" y="10" width="20" height="20" stroke="#F5B301" stroke-width="1.4" transform="rotate(45 20 20)"/>
                        <path d="M13 27V15l7 7 7-7v12" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-[19px] font-extrabold tracking-[0.08em] text-navy uppercase">Mandala</span>
                    <span class="block text-[11px] font-bold tracking-[0.34em] text-gold-dark uppercase">Construction</span>
                </span>
            </a>

            <nav class="hidden lg:flex items-center gap-8" aria-label="Primary">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
                <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">Services</a>
                <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a>
                <a href="{{ route('team') }}" class="nav-link {{ request()->routeIs('team') ? 'active' : '' }}">Team</a>
                <a href="{{ route('gallery') }}" class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a>
                <a href="{{ route('blog.index') }}" class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('quote') }}" class="btn-gold hidden md:inline-flex !py-3">Get a Quote</a>
                <button type="button" data-menu-btn aria-expanded="false" aria-label="Toggle menu" class="lg:hidden inline-flex h-11 w-11 items-center justify-center rounded-md border-2 border-navy/15 text-navy hover:border-gold transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                </button>
            </div>
        </div>
    </div>

    <div data-mobile-menu class="hidden lg:hidden border-t border-navy/10 bg-white shadow-lg">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 py-4 flex flex-col gap-1" aria-label="Mobile">
            <a href="{{ route('home') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">Home</a>
            <a href="{{ route('about') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">About Us</a>
            <a href="{{ route('services.index') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">Services</a>
            <a href="{{ route('projects.index') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">Projects</a>
            <a href="{{ route('team') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">Team</a>
            <a href="{{ route('gallery') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">Gallery</a>
            <a href="{{ route('blog.index') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">Blog</a>
            <a href="{{ route('contact') }}" class="rounded-md px-4 py-3 font-bold text-navy hover:bg-cream">Contact</a>
            <a href="{{ route('quote') }}" class="btn-gold mt-2">Get a Quote</a>
        </nav>
    </div>
</header>
