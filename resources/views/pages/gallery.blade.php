@extends('layouts.app')

@section('title', 'Project Gallery')
@section('meta_description', 'Photographic gallery of Mandala Construction projects — sites, structures, interiors and completed buildings.')

@section('content')
<x-page-hero title="Project Gallery" eyebrow="Gallery"
    subtitle="Inside our sites and finished buildings. Filter by category to explore construction, design, interiors and completed works." />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3" role="group" aria-label="Filter gallery">
            <button type="button" data-filter-btn="all" class="filter-btn active">All Images</button>
            @foreach($categories as $category)
                <button type="button" data-filter-btn="{{ $category }}" class="filter-btn">{{ $category }}</button>
            @endforeach
        </div>

        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($images as $image)
                <figure data-filter-item="{{ $image->category }}" class="reveal group relative img-zoom rounded-md">
                    <img src="{{ $image->image }}" alt="{{ $image->title }}" loading="lazy" class="w-full aspect-[16/10] object-cover">
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-deep/92 to-transparent px-5 pb-4 pt-12">
                        <span class="block text-[11px] font-extrabold uppercase tracking-[0.18em] text-gold">{{ $image->category }}</span>
                        <span class="block mt-1 font-extrabold text-white">{{ $image->title }}</span>
                    </figcaption>
                </figure>
            @empty
                <p class="text-navy-muted font-semibold">Gallery images coming soon.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
