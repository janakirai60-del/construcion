@extends('layouts.app')

@section('title', $project->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($project->description ?? $project->title), 160))
@section('og_image', $project->image_url)
@section('og_type', 'article')

@section('content')
<x-page-hero :title="$project->title" eyebrow="Projects" :subtitle="$project->location" />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-[1.6fr_1fr] gap-12">
            <div>
                <div class="img-zoom rounded-md reveal">
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" fetchpriority="high" decoding="async" class="w-full aspect-[16/9] object-cover rounded-md">
                </div>

                @if(!empty($project->gallery_urls))
                    <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($project->gallery_urls as $image)
                            <div class="img-zoom rounded-md reveal">
                                <img src="{{ $image }}" alt="{{ $project->title }} gallery image" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-md">
                            </div>
                        @endforeach
                    </div>
                @endif

                <h2 class="mt-10 text-3xl font-extrabold text-navy reveal">Project Overview</h2>
                <p class="mt-4 leading-relaxed text-navy-muted reveal">{{ $project->description }}</p>
            </div>

            <aside class="space-y-7">
                <div class="blueprint-bg rounded-md p-8 reveal">
                    <h3 class="font-extrabold text-white text-xl">Project Facts</h3>
                    <div class="gold-rule mt-3"></div>
                    <dl class="mt-6 space-y-4 text-sm">
                        @foreach([
                            ['Category', $project->category],
                            ['Location', $project->location],
                            ['Client', $project->client],
                            ['Status', $project->status],
                            ['Start Date', $project->start_date?->format('M j, Y')],
                            ['Completion Date', $project->completion_date?->format('M j, Y')],
                            ['Programme', $project->timeline_label],
                            ['Completed', $project->completion_date ? null : $project->year],
                            ['Project Value', $project->budget_display],
                            ['Built Area', $project->area_display],
                        ] as [$label, $value])
                            @if($value)
                                <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                                    <dt class="font-bold text-white/60 uppercase tracking-wider text-[12px]">{{ $label }}</dt>
                                    <dd class="font-extrabold text-gold-light text-right">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                    <a href="{{ route('quote') }}" class="btn-gold mt-7 w-full">Start a Similar Project</a>
                </div>

                <div class="border border-navy/10 rounded-md p-8 reveal">
                    <h3 class="font-extrabold text-navy">Explore More</h3>
                    <div class="mt-4 flex flex-col gap-2">
                        <a href="{{ route('projects.index', ['category' => $project->category]) }}" class="rounded-md bg-cream px-4 py-3 text-sm font-bold text-navy hover:text-gold-dark transition">More {{ $project->category }} Projects</a>
                        <a href="{{ route('projects.index') }}" class="rounded-md bg-cream px-4 py-3 text-sm font-bold text-navy hover:text-gold-dark transition">All Projects</a>
                        <a href="{{ route('gallery') }}" class="rounded-md bg-cream px-4 py-3 text-sm font-bold text-navy hover:text-gold-dark transition">View Gallery</a>
                    </div>
                </div>
            </aside>
        </div>

        @if($relatedProjects->isNotEmpty())
            <div class="mt-20">
                <x-section-heading eyebrow="Related Work" align="left" title="More {{ $project->category }} Projects" />
                <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($relatedProjects as $related)
                        <x-project-card :project="$related" class="reveal" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
