@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Learn about Mandala Construction — 18 years of premium building across commercial, residential, industrial and public projects.')

@section('content')
<x-page-hero title="About Mandala Construction" eyebrow="About Us"
    subtitle="Eighteen years, {{ config('mandala.stats.1.value') }}{{ config('mandala.stats.1.suffix') }} buildings and one unchanging principle: build it properly, or do not build it at all." />

<section class="py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-14 items-center">
        <div class="reveal">
            <x-section-heading eyebrow="Our Story" align="left"
                title="From a Two-Man Crew to a Regional Builder of Record"
                subtitle="Mandala Construction began in 2008 as a specialist structural crew. Word of mouth — and a reputation for finishing what others abandoned — carried us into general contracting, then design-build, and today a fully integrated team of 320+ professionals." />
            <p class="mt-5 leading-relaxed text-navy-muted">We remain deliberately selective: a limited number of projects each year, each with named leadership, documented quality systems and direct access to our directors. That focus is why developers, institutions and homeowners trust us with their most important buildings.</p>
            <div class="mt-8 grid grid-cols-3 gap-6 border-t-2 border-cream pt-8">
                <div><p class="text-3xl font-extrabold text-navy">{{ config('mandala.stats.1.value') }}<span class="text-gold">{{ config('mandala.stats.1.suffix') }}</span></p><p class="text-[12px] font-bold uppercase tracking-widest text-navy-muted mt-1">Projects</p></div>
                <div><p class="text-3xl font-extrabold text-navy">2.4M</p><p class="text-[12px] font-bold uppercase tracking-widest text-navy-muted mt-1">Man-Hours</p></div>
                <div><p class="text-3xl font-extrabold text-navy">0</p><p class="text-[12px] font-bold uppercase tracking-widest text-navy-muted mt-1">Lost-Time Injuries</p></div>
            </div>
        </div>
        <div class="relative reveal">
            <img src="{{ config('mandala.about_image') }}" alt="Mandala Construction site" loading="lazy" decoding="async" class="rounded-md w-full aspect-[4/3] object-cover shadow-2xl">
            <div class="absolute -bottom-6 left-6 bg-gold text-navy rounded-md px-6 py-4 shadow-xl">
                <p class="font-serif-display italic text-xl font-semibold">Since 2008</p>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.2em]">Built on Trust</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-cream py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="Our Values" class="reveal" title="What Every Mandala Site Runs On" />
        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @foreach([
                ['Safety First', 'No programme pressure ever outranks a safe site. Daily toolbox talks, audited PPE and stop-work authority for every worker.'],
                ['Integrity in Numbers', 'Itemised estimates, open-book cost reporting and variations approved in writing before work begins.'],
                ['Craftsmanship', 'Certified trades, premium materials and finishing standards checked against written specifications — never eye-balled.'],
                ['Accountability', 'A named project manager and engineer for every build, reachable directly, with weekly written progress reports.'],
            ] as [$h, $t])
                <div class="reveal bg-white rounded-md border border-navy/10 p-8 card-lift">
                    <span class="gold-rule block"></span>
                    <h3 class="mt-5 text-lg font-extrabold text-navy">{{ $h }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-navy-muted">{{ $t }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20 lg:py-24">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="Milestones" class="reveal" title="The Journey So Far" />
        <div class="mt-14 relative">
            <div class="absolute left-4 sm:left-1/2 top-0 bottom-0 w-0.5 bg-gold/40 -translate-x-1/2"></div>
            @foreach([
                ['2008', 'Founded', 'Mandala Construction founded as a structural contracting crew of six.'],
                ['2013', 'Design-Build Division', 'In-house architecture and engineering studio launched, enabling turnkey delivery.'],
                ['2018', '200th Project', 'Completed our 200th project and opened the civil engineering division.'],
                ['2022', 'Safety Milestone', 'Surpassed 2 million man-hours with zero lost-time incidents.'],
                ['2025', '450+ Projects Delivered', '$180M+ in completed works across commercial, residential and public sectors.'],
            ] as $i => [$year, $h, $t])
                <div class="reveal relative flex {{ $i % 2 ? 'sm:justify-start' : 'sm:justify-end' }} mb-10 pl-12 sm:pl-0">
                    <span class="absolute left-4 sm:left-1/2 top-2 -translate-x-1/2 flex h-9 w-9 items-center justify-center rounded-full bg-gold text-navy shadow-lg z-10">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </span>
                    <div class="w-full sm:w-[calc(50%-2.5rem)] bg-white border border-navy/10 rounded-md p-6 card-lift">
                        <p class="font-serif-display italic text-2xl font-bold text-gold-dark">{{ $year }}</p>
                        <h3 class="mt-1 font-extrabold text-navy">{{ $h }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-navy-muted">{{ $t }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-cream py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-heading eyebrow="Our Leadership" class="reveal" title="Meet the Team" subtitle="Experienced directors and engineers who remain personally accountable for every project." />
        <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @forelse($team as $member)
                <x-team-card :member="$member" class="reveal" />
            @empty
                <p class="text-navy-muted font-semibold">Team profiles coming soon.</p>
            @endforelse
        </div>
        <div class="mt-14 text-center reveal">
            <a href="{{ route('quote') }}" class="btn-gold">Start Your Project With Us</a>
            <a href="{{ route('team') }}" class="btn-navy ml-3">Meet the Full Team</a>
        </div>
    </div>
</section>
@endsection
