@props(['project'])

<article {{ $attributes->merge(['class' => 'card-lift group bg-white border border-navy/10 rounded-md overflow-hidden flex flex-col']) }}>
    <a href="{{ route('projects.show', $project) }}" class="img-zoom relative block aspect-[16/10]">
        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" loading="lazy" class="h-full w-full object-cover">
        <span class="absolute top-4 left-4 gold-angle bg-gold text-navy text-[11px] font-extrabold uppercase tracking-wider px-3 py-1.5">{{ $project->category }}</span>
        @if($project->status !== 'Completed')
            <span class="absolute top-4 right-4 {{ $project->status_badge_class }} text-[11px] font-extrabold uppercase tracking-wider px-3 py-1.5 rounded-sm">{{ $project->status }}</span>
        @endif
    </a>
    <div class="p-6 flex flex-col flex-1">
        <div class="flex items-center gap-2 text-[13px] font-bold text-navy-muted">
            <svg class="h-4 w-4 text-gold-dark" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
            {{ $project->location }} @if($project->year) &middot; {{ $project->year }} @endif
        </div>
        <h3 class="mt-2.5 text-lg font-extrabold text-navy leading-snug">
            <a href="{{ route('projects.show', $project) }}" class="hover:text-gold-dark transition">{{ $project->title }}</a>
        </h3>
        <p class="mt-2.5 text-sm leading-relaxed text-navy-muted line-clamp-3 flex-1">{{ \Illuminate\Support\Str::limit(strip_tags($project->description ?? $project->title), 140) }}</p>
        <a href="{{ route('projects.show', $project) }}" class="mt-5 inline-flex items-center gap-2 text-[13px] font-extrabold uppercase tracking-wider text-gold-dark hover:text-navy transition">
            View Project
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
