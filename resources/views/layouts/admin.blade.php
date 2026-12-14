<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#70101D">
    <title>@yield('title', 'Admin') | Mandala Construction</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-cream text-navy antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside data-mobile-menu class="hidden lg:flex lg:flex-col lg:w-72 shrink-0 bg-navy-dark text-white lg:min-h-screen lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto">
            <div class="p-6 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center bg-navy rounded-sm border border-white/10">
                        <svg class="h-7 w-7" viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect x="4" y="4" width="32" height="32" stroke="#F5B301" stroke-width="2"/><path d="M13 27V15l7 7 7-7v12" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block font-extrabold tracking-[0.08em] uppercase">Mandala</span>
                        <span class="block text-[10px] font-bold tracking-[0.34em] text-gold uppercase">Admin Panel</span>
                    </span>
                </a>
            </div>
            @php($user = auth()->user())
            @php($link = fn ($route, $label, $badge = null) => '<a href="'.route($route).'" class="flex items-center justify-between gap-3 rounded-md px-4 py-3 '.(request()->routeIs($route === 'admin.dashboard' ? 'admin.dashboard' : $route.'.'.'*') || request()->routeIs($route) ? 'bg-gold text-navy' : 'text-white/80 hover:bg-white/10 hover:text-white').'"><span>'.$label.'</span>'.($badge ? '<span class="rounded-full bg-red-600 px-2 py-0.5 text-[11px] font-extrabold text-white">'.$badge.'</span>' : '').'</a>')
            <nav class="p-4 space-y-1 text-sm font-bold overflow-y-auto" aria-label="Admin">
                {!! $link('admin.dashboard', 'Dashboard') !!}
                @if($user->hasPermission('services.manage'))
                    {!! $link('admin.services.index', 'Services') !!}
                    {!! $link('admin.projects.index', 'Projects') !!}
                @endif
                @if($user->hasPermission('blog.manage'))
                    {!! $link('admin.blog.index', 'Blog Posts') !!}
                @endif
                @if($user->hasPermission('gallery.manage'))
                    {!! $link('admin.gallery.index', 'Gallery') !!}
                @endif
                @if($user->hasPermission('team.manage'))
                    {!! $link('admin.team.index', 'Team') !!}
                @endif
                @if($user->hasPermission('testimonials.manage'))
                    {!! $link('admin.testimonials.index', 'Testimonials') !!}
                @endif
                @if($user->hasPermission('categories.manage'))
                    {!! $link('admin.categories.index', 'Categories') !!}
                @endif
                @if($user->hasPermission('enquiries.manage'))
                    {!! $link('admin.messages.index', 'Contact Messages', ($adminUnreadMessages ?? 0) > 0 ? $adminUnreadMessages : null) !!}
                    {!! $link('admin.quotes.index', 'Quote Requests', ($adminNewQuotes ?? 0) > 0 ? $adminNewQuotes : null) !!}
                @endif
                @if($user->hasPermission('settings.manage'))
                    {!! $link('admin.settings.edit', 'Website Settings') !!}
                @endif
                @if($user->isSuperAdmin())
                    {!! $link('admin.users.index', 'Users &amp; Roles') !!}
                @endif
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-md px-4 py-3 text-white/80 hover:bg-white/10 hover:text-white">View Website</a>
            </nav>
            <div class="mt-auto">
                <div class="px-6 pb-2 text-[13px]">
                    <p class="font-bold text-white">{{ $user->name }}</p>
                    <p class="text-gold-light font-bold uppercase tracking-widest" style="font-size: 10px;">{{ $user->role->label() }}</p>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-md border-2 border-white/20 px-4 py-3 text-sm font-extrabold uppercase tracking-wider hover:border-gold hover:text-gold-light transition">Logout</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            <header class="sticky top-0 z-40 border-b border-navy/10 bg-white/95 backdrop-blur">
                <div class="mx-auto flex max-w-6xl items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <button type="button" data-menu-btn aria-expanded="false" aria-label="Toggle navigation menu" class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-navy/15 text-navy lg:hidden">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                    <form method="GET" action="{{ route('admin.search') }}" class="hidden sm:flex flex-1 max-w-md items-center gap-2" role="search">
                        <input type="search" name="q" value="{{ request('q') }}" minlength="2" placeholder="Search projects, posts, messages…" class="form-input !py-2.5" aria-label="Search admin">
                        <button type="submit" class="btn-gold !py-2.5 shrink-0">Search</button>
                    </form>
                    <div class="ml-auto flex items-center gap-3">
                        <details class="relative">
                            <summary class="flex cursor-pointer items-center gap-2.5 rounded-md px-2 py-1.5 hover:bg-cream list-none [&::-webkit-details-marker]:hidden">
                                @if($user->avatar_url)
                                    <img src="{{ $user->avatar_url }}" alt="" class="h-10 w-10 rounded-full object-cover border-2 border-gold">
                                @else
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-navy text-sm font-extrabold text-white border-2 border-gold">{{ $user->initials }}</span>
                                @endif
                                <span class="hidden text-left leading-tight md:block">
                                    <span class="block text-sm font-extrabold text-navy">{{ $user->name }}</span>
                                    <span class="block text-[11px] font-bold uppercase tracking-wider text-gold-dark">{{ $user->role->label() }}</span>
                                </span>
                                <svg class="h-4 w-4 text-navy-muted" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                            </summary>
                            <div class="absolute right-0 z-50 mt-2 w-56 rounded-md border border-navy/10 bg-white py-2 shadow-xl">
                                <a href="{{ route('admin.profile.edit') }}" class="block px-5 py-2.5 text-sm font-bold text-navy hover:bg-cream">My Profile</a>
                                <a href="{{ route('home') }}" class="block px-5 py-2.5 text-sm font-bold text-navy hover:bg-cream">View Website</a>
                                <form method="POST" action="{{ route('admin.logout') }}" class="border-t border-navy/10 mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="block w-full px-5 py-2.5 text-left text-sm font-bold text-red-600 hover:bg-cream">Logout</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.search') }}" class="flex gap-2 px-4 pb-3 sm:hidden" role="search">
                    <input type="search" name="q" value="{{ request('q') }}" minlength="2" placeholder="Search admin…" class="form-input !py-2.5 flex-1" aria-label="Search admin">
                    <button type="submit" class="btn-gold !py-2.5 shrink-0">Go</button>
                </form>
            </header>

            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8">
                @if(session('success'))
                    <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-800">{{ session('success') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
