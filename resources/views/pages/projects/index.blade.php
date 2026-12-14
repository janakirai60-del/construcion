@extends('layouts.app')

@section('title', 'Our Projects')
@section('meta_description', 'Browse completed and ongoing commercial, residential, industrial and public projects by Mandala Construction.')

@section('content')
<x-page-hero title="Our Projects" eyebrow="Portfolio"
    subtitle="{{ config('mandala.stats.1.value') }}{{ config('mandala.stats.1.suffix') }} buildings delivered across commercial, residential, industrial and public sectors. Filter by category to explore our work." />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex flex-wrap gap-3" role="group" aria-label="Filter projects by category">
                <a href="{{ route('projects.index', array_filter(['status' => $activeStatus ?? null])) }}" class="filter-btn {{ !$activeCategory ? 'active' : '' }}">All Projects</a>
                @foreach($categories as $category)
                    <a href="{{ route('projects.index', array_filter(['category' => $category, 'status' => $activeStatus ?? null])) }}" class="filter-btn {{ $activeCategory === $category ? 'active' : '' }}">{{ $category }}</a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('projects.index') }}" class="ml-auto flex items-center gap-2">
                @if($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory }}">@endif
                <label for="status-filter" class="text-sm font-extrabold text-navy">Status</label>
                <select id="status-filter" name="status" class="form-input !py-2.5 !w-auto" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ ($activeStatus ?? null) === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <p class="mt-6 text-sm font-semibold text-navy-muted">
            Showing {{ $projects->count() }} of {{ $projects->total() }} project{{ $projects->total() === 1 ? '' : 's' }}
            @if($activeCategory) in {{ $activeCategory }} @endif
            @if($activeStatus) &middot; {{ $activeStatus }} @endif
        </p>

        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($projects as $project)
                <x-project-card :project="$project" class="reveal" />
            @empty
                <div class="sm:col-span-2 lg:col-span-3 rounded-md border border-navy/10 bg-white px-6 py-14 text-center">
                    <p class="font-bold text-navy text-lg">No projects found.</p>
                    <p class="mt-1 text-sm font-semibold text-navy-muted">Try a different category or status.</p>
                    <a href="{{ route('projects.index') }}" class="btn-gold mt-5 inline-flex">View All Projects</a>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $projects->links() }}
        </div>
    </div>
</section>
@endsection
