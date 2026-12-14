@extends('layouts.app')

@section('title', 'Our Team')
@section('meta_description', 'Meet the Mandala Construction team — directors, architects, engineers and project specialists behind 450+ delivered projects.')

@section('content')
<x-page-hero title="Meet Our Team" eyebrow="Team"
    subtitle="320+ architects, engineers and certified craftspeople — led by a hands-on executive team that stays personally accountable for every build." />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @forelse($team as $member)
                <x-team-card :member="$member" class="reveal" />
            @empty
                <p class="text-navy-muted font-semibold">Team profiles coming soon.</p>
            @endforelse
        </div>

        <div class="mt-16 grid md:grid-cols-3 gap-6">
            @foreach([
                ['320+', 'Specialists & Craftspeople', 'Engineers, architects, surveyors and certified trades employed directly — never day labour.'],
                ['14', 'Countries of Experience', 'Our leadership team has delivered projects across three continents and every climate zone.'],
                ['1', 'Named Leader Per Project', 'Every build has a project manager and engineer whose name is on your contract.'],
            ] as [$value, $label, $text])
                <div class="reveal blueprint-bg rounded-md p-8 text-center">
                    <p class="text-4xl font-extrabold text-gold">{{ $value }}</p>
                    <p class="mt-2 text-[12px] font-extrabold uppercase tracking-[0.18em] text-white">{{ $label }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-white/70">{{ $text }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-16 reveal bg-cream border border-navy/10 rounded-md p-9 sm:p-12 grid lg:grid-cols-[1fr_auto] gap-8 items-center">
            <div>
                <span class="eyebrow">Join the Team</span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-navy">Build Your Career With Mandala</h2>
                <p class="mt-3 text-navy-muted leading-relaxed max-w-2xl">We are always looking for engineers, architects and site professionals who hold themselves to our standard. Send your profile and tell us which project you would want to work on.</p>
            </div>
            <a href="{{ route('contact') }}" class="btn-gold">Contact Us</a>
        </div>
    </div>
</section>
@endsection
