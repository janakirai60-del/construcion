@props(['service'])

@php
    $icons = [
        'building' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a1 1 0 011-1h8a1 1 0 011 1v16M15 9h4a1 1 0 011 1v11M8 7h2m-2 4h2m-2 4h2m5-6h2m-2 4h2"/>',
        'drafting' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.5 19.213l-4.5 1.125 1.125-4.5L16.863 3.487zM12 8.25l3.75 3.75"/>',
        'tools' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085"/>',
        'crane' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5m0 0l14 4m-14-4h4m10 4l-6 8m6-8v6m-6 2h6"/>',
        'interior' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5 9.5V21h14V9.5M9 21v-6h6v6"/>',
        'clipboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M9 12.75L11.25 15 15 9.75M15 4.5H9m6 0a1.5 1.5 0 011.5-1.5h.75A1.5 1.5 0 0118.75 4.5v.75m-9.75 0A1.5 1.5 0 007.5 3h-.75A1.5 1.5 0 005.25 4.5v.75M6 20.25h12a1.5 1.5 0 001.5-1.5V5.25A1.5 1.5 0 0018 3.75H6a1.5 1.5 0 00-1.5 1.5v13.5A1.5 1.5 0 006 20.25z"/>',
    ];
    $icon = $icons[$service->icon] ?? $icons['building'];
@endphp

<article {{ $attributes->merge(['class' => 'card-lift group relative bg-white border border-navy/10 rounded-md overflow-hidden flex flex-col']) }}>
    <div class="h-1.5 bg-gold scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></div>
    <div class="p-8 flex flex-col flex-1">
        <div class="flex h-16 w-16 items-center justify-center rounded-sm bg-navy text-white group-hover:bg-gold group-hover:text-navy transition-colors duration-300">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $icon !!}</svg>
        </div>
        <h3 class="mt-6 text-xl font-extrabold text-navy">
            <a href="{{ route('services.show', $service) }}" class="hover:text-gold-dark transition">{{ $service->name }}</a>
        </h3>
        <p class="mt-3 text-[15px] leading-relaxed text-navy-muted flex-1">{{ $service->short_description }}</p>
        <a href="{{ route('services.show', $service) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-extrabold uppercase tracking-wider text-gold-dark hover:text-navy transition">
            Learn More
            <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
