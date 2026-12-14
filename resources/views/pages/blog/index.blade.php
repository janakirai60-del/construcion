@extends('layouts.app')

@section('title', 'Blog — Construction Insights & Company News')
@section('meta_description', 'Practical guides, industry insights and company news from the Mandala Construction team.')

@section('content')
<x-page-hero title="The Mandala Blog" eyebrow="Blog & Insights"
    subtitle="Practical advice for owners and developers, honest insight into how projects succeed, and news from our sites." />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3" role="group" aria-label="Filter articles by category">
            <a href="{{ route('blog.index') }}" class="filter-btn {{ !$activeCategory ? 'active' : '' }}">All Articles</a>
            @foreach($categories as $category)
                <a href="{{ route('blog.index', ['category' => $category]) }}" class="filter-btn {{ $activeCategory === $category ? 'active' : '' }}">{{ $category }}</a>
            @endforeach
        </div>

        <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($posts as $post)
                <x-blog-card :post="$post" class="reveal" />
            @empty
                <p class="text-navy-muted font-semibold">No articles found in this category yet.</p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection
