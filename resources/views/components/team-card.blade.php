@props(['member'])

<article {{ $attributes->merge(['class' => 'card-lift group bg-white border border-navy/10 rounded-md overflow-hidden text-center flex flex-col']) }}>
    <div class="img-zoom relative">
        <img src="{{ $member->image_url }}" alt="{{ $member->name }}" loading="lazy" class="w-full aspect-[4/5] object-cover">
        <span class="absolute bottom-0 inset-x-0 h-1.5 bg-gold scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></span>
    </div>
    <div class="px-6 py-6 flex flex-col flex-1">
        <h3 class="font-extrabold text-navy text-lg">{{ $member->name }}</h3>
        <p class="mt-1 text-[12px] font-extrabold text-gold-dark uppercase tracking-[0.14em]">{{ $member->role }}</p>
        @if($member->bio)
            <p class="mt-3 text-sm leading-relaxed text-navy-muted flex-1">{{ $member->bio }}</p>
        @endif
    </div>
</article>
