<div class="topbar bg-navy-dark text-white d-none d-md-block" style="font-size: 13px;">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 py-2">
            <div class="d-flex flex-wrap align-items-center gap-4">
                <a href="{{ config('mandala.phone_href') }}" class="d-inline-flex align-items-center gap-1">
                    <svg width="14" height="14" class="text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    {{ config('mandala.phone') }}
                </a>
                <a href="{{ config('mandala.email_href') }}" class="d-none d-lg-inline-flex align-items-center gap-1">
                    <svg width="14" height="14" class="text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    {{ config('mandala.email') }}
                </a>
                <span class="d-none d-xl-inline-flex align-items-center gap-1">
                    <svg width="14" height="14" class="text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ config('mandala.hours') }}
                </span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-lg-inline text-gold-light fw-bold">{{ config('mandala.license') }}</span>
                <a href="{{ route('admin.login') }}" class="fw-bold text-gold-light">Admin Login</a>
            </div>
        </div>
    </div>
</div>

<header class="main-navbar navbar navbar-expand-lg navbar-light bg-white sticky-top py-2" data-main-navbar>
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 me-lg-4" href="{{ route('home') }}" aria-label="Mandala Construction home">
            <span class="d-flex align-items-center justify-content-center bg-navy rounded-1 flex-shrink-0" style="width: 48px; height: 48px;">
                <svg width="32" height="32" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                    <rect x="4" y="4" width="32" height="32" stroke="#F5B301" stroke-width="2"/>
                    <rect x="10" y="10" width="20" height="20" stroke="#F5B301" stroke-width="1.4" transform="rotate(45 20 20)"/>
                    <path d="M13 27V15l7 7 7-7v12" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span style="line-height: 1.15;">
                <span class="d-block fw-extrabold text-navy text-uppercase" style="font-size: 19px; letter-spacing: 0.08em; font-weight: 800;">Mandala</span>
                <span class="d-block text-gold-dark text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.34em;">Construction</span>
            </span>
        </a>

        <button class="navbar-toggler border-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav" data-mobile-nav>
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">Projects</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('team') ? 'active' : '' }}" href="{{ route('team') }}">Team</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">Blog</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                    <a href="{{ route('quote') }}" class="btn btn-gold d-block d-lg-inline-flex text-center">Get a Quote</a>
                </li>
            </ul>
        </div>
    </div>
</header>
