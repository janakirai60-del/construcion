@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt)
@section('og_image', $post->image_url)
@section('og_type', 'article')

@section('content')
<x-page-hero :title="$post->category" eyebrow="Blog" :subtitle="$post->title" />

<article class="py-16 lg:py-20">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <p class="reveal flex flex-wrap items-center gap-x-3 gap-y-1 text-[12px] font-extrabold uppercase tracking-[0.16em] text-navy-muted">
            <span class="gold-angle bg-gold text-navy px-3 py-1.5">{{ $post->category }}</span>
            <span>{{ $post->published_at?->format('d F Y') }}</span>
            <span class="text-gold" aria-hidden="true">•</span>
            <span>{{ $post->reading_time }} min read</span>
            @if($post->author)
                <span class="text-gold" aria-hidden="true">•</span>
                <span>By {{ $post->author }}</span>
            @endif
        </p>

        <h1 class="reveal mt-5 text-3xl sm:text-[2.6rem] font-extrabold leading-[1.15] text-navy text-balance">{{ $post->title }}</h1>
        <p class="reveal mt-5 text-lg leading-relaxed text-navy-muted font-semibold">{{ $post->excerpt }}</p>

        <div class="img-zoom rounded-md mt-9 reveal">
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" fetchpriority="high" decoding="async" class="w-full aspect-[16/9] object-cover rounded-md">
        </div>

        <div class="reveal mt-10 space-y-5 text-[17px] leading-[1.85] text-navy/85">
            @foreach(preg_split("/\n\s*\n/", trim($post->content)) as $paragraph)
                <p>{{ trim($paragraph) }}</p>
            @endforeach
        </div>

        <div class="reveal mt-12 flex flex-wrap items-center justify-between gap-4 border-t-2 border-cream pt-8">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm font-extrabold uppercase tracking-wider text-gold-dark hover:text-navy transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12l7.5-7.5M3 12h18"/></svg>
                Back to Blog
            </a>
            <a href="{{ route('quote') }}" class="btn-gold">Discuss Your Project</a>
        </div>

        @if($post->author)
            <div class="reveal mt-10 flex items-center gap-5 rounded-md border border-navy/10 bg-cream/70 p-6">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-navy font-serif-display italic text-2xl font-bold text-white">{{ strtoupper(substr($post->author, 0, 1)) }}</span>
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-gold-dark">Written by</p>
                    <p class="mt-1 text-lg font-extrabold text-navy">{{ $post->author }}</p>
                    <p class="text-sm text-navy-muted">Mandala Construction — building landmarks since 2008.</p>
                </div>
            </div>
        @endif
    </div>
</article>

@if($relatedPosts->isNotEmpty())
    <section class="bg-cream py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading eyebrow="Keep Reading" align="left" title="More From {{ $post->category }}" />
            <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($relatedPosts as $related)
                    <x-blog-card :post="$related" class="reveal" />
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
