@props([
    'title' => '',
    'eyebrow' => null,
    'subtitle' => null,
])

<section class="blueprint-bg relative overflow-hidden">
    <div class="absolute inset-y-0 right-0 hidden lg:block w-1/3 opacity-25">
        <img src="{{ config('mandala.hero_image') }}" alt="" fetchpriority="high" decoding="async" class="h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/70 to-transparent"></div>
    </div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <nav class="flex items-center gap-2 text-[13px] font-bold text-white/70" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold-light transition">Home</a>
            <svg class="h-3.5 w-3.5 text-gold" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-gold-light">{{ $eyebrow ?? $title }}</span>
        </nav>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold text-white tracking-tight">{{ $title }}</h1>
        <div class="gold-rule mt-5"></div>
        @if($subtitle)
            <p class="mt-5 max-w-2xl text-white/80 leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="diagonal-stripes h-2"></div>
</section>
