@props(['post'])

<article {{ $attributes->merge(['class' => 'card-lift group bg-white border border-navy/10 rounded-md overflow-hidden flex flex-col']) }}>
    <a href="{{ route('blog.show', $post) }}" class="img-zoom relative block aspect-[16/10]">
        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="h-full w-full object-cover">
        <span class="absolute top-4 left-4 gold-angle bg-gold text-navy text-[11px] font-extrabold uppercase tracking-wider px-3 py-1.5">{{ $post->category }}</span>
    </a>
    <div class="p-6 flex flex-col flex-1">
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[12px] font-bold uppercase tracking-wider text-navy-muted">
            <span>{{ $post->published_at?->format('d M Y') }}</span>
            <span class="text-gold" aria-hidden="true">•</span>
            <span>{{ $post->reading_time }} min read</span>
            @if($post->author)
                <span class="text-gold" aria-hidden="true">•</span>
                <span>{{ $post->author }}</span>
            @endif
        </p>
        <h3 class="mt-3 text-lg font-extrabold text-navy leading-snug">
            <a href="{{ route('blog.show', $post) }}" class="hover:text-gold-dark transition">{{ $post->title }}</a>
        </h3>
        <p class="mt-2.5 text-sm leading-relaxed text-navy-muted line-clamp-3 flex-1">{{ $post->excerpt }}</p>
        <a href="{{ route('blog.show', $post) }}" class="mt-5 inline-flex items-center gap-2 text-[13px] font-extrabold uppercase tracking-wider text-gold-dark hover:text-navy transition">
            Read Article
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
