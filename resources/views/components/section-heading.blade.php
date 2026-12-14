@props([
    'eyebrow' => '',
    'title' => '',
    'subtitle' => null,
    'align' => 'center',
    'light' => false,
])

<div class="{{ $align === 'center' ? 'text-center mx-auto' : '' }} max-w-2xl {{ $attributes->get('class') }}">
    @if($eyebrow)
        <span class="eyebrow {{ $light ? 'eyebrow-light' : '' }} {{ $align === 'center' ? 'justify-center' : '' }}">{{ $eyebrow }}</span>
    @endif
    <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold tracking-tight leading-[1.12] {{ $light ? 'text-white' : 'text-navy' }} text-balance">{{ $title }}</h2>
    @if($subtitle)
        <p class="mt-4 text-base leading-relaxed {{ $light ? 'text-white/75' : 'text-navy-muted' }}">{{ $subtitle }}</p>
    @endif
</div>
