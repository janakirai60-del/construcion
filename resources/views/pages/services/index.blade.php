@extends('layouts.app')

@section('title', 'Our Services')
@section('meta_description', 'General contracting, architectural design, renovation, civil engineering, interior fit-out and project management by Mandala Construction.')

@section('content')
<x-page-hero title="Our Services" eyebrow="Services"
    subtitle="Integrated construction services delivered by our own architects, engineers and certified crews — one contract, one accountable partner." />

<section class="py-20 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($services as $service)
                <x-service-card :service="$service" class="reveal" />
            @empty
                <p class="text-navy-muted font-semibold">Services are being updated. Please contact us for details.</p>
            @endforelse
        </div>

        <div class="mt-16 blueprint-bg rounded-md p-9 sm:p-12 grid lg:grid-cols-[1fr_auto] gap-8 items-center reveal">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Not Sure Which Service You Need?</h2>
                <p class="mt-3 text-white/75 leading-relaxed max-w-2xl">Tell us about your project and a Mandala consultant will recommend the right delivery route — with a transparent estimate attached.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('quote') }}" class="btn-gold">Get a Free Quote</a>
                <a href="{{ route('contact') }}" class="btn-outline-light">Talk to Us</a>
            </div>
        </div>
    </div>
</section>
@endsection
