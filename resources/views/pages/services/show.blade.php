@extends('layouts.app')

@section('title', $service->name)
@section('meta_description', $service->short_description)
@section('og_image', $service->image_url)

@section('content')
<x-page-hero :title="$service->name" eyebrow="Services" :subtitle="$service->short_description" />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[1.6fr_1fr] gap-12">
        <div>
            <div class="img-zoom rounded-md reveal">
                <img src="{{ $service->image_url }}" alt="{{ $service->name }}" fetchpriority="high" decoding="async" class="w-full aspect-[16/9] object-cover rounded-md">
            </div>
            <h2 class="mt-10 text-3xl font-extrabold text-navy reveal">About This Service</h2>
            <p class="mt-4 leading-relaxed text-navy-muted reveal">{{ $service->description ?? $service->short_description }}</p>

            @if(!empty($service->features))
                <h3 class="mt-10 text-2xl font-extrabold text-navy reveal">What Is Included</h3>
                <ul class="mt-5 grid sm:grid-cols-2 gap-4">
                    @foreach($service->features as $feature)
                        <li class="reveal flex gap-3 rounded-md border border-navy/10 bg-cream/60 px-5 py-4">
                            <svg class="h-5 w-5 shrink-0 mt-0.5 text-gold-dark" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            <span class="font-semibold text-navy/85 text-[15px]">{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <aside class="space-y-7">
            <div class="bg-navy rounded-md p-8 reveal">
                <h3 class="font-extrabold text-white text-xl">Start This Service</h3>
                <div class="gold-rule mt-3"></div>
                <p class="mt-4 text-sm leading-relaxed text-white/75">Request an itemised estimate for {{ $service->name }}. A consultant will respond within one business day.</p>
                <a href="{{ route('quote', ['service' => $service->name]) }}" class="btn-gold mt-6 w-full">Request a Quote</a>
                <a href="{{ config('mandala.phone_href') }}" class="mt-4 flex items-center justify-center gap-2 text-sm font-extrabold text-gold-light hover:text-white transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    {{ config('mandala.phone') }}
                </a>
            </div>

            <div class="border border-navy/10 rounded-md p-8 reveal">
                <h3 class="font-extrabold text-navy text-lg">All Services</h3>
                <ul class="mt-4 space-y-1">
                    <li><a href="{{ route('services.index') }}" class="flex items-center justify-between rounded-md px-3 py-2.5 text-sm font-bold text-gold-dark hover:bg-cream">All Services <span aria-hidden="true">&rarr;</span></a></li>
                    @foreach($otherServices as $other)
                        <li><a href="{{ route('services.show', $other) }}" class="flex items-center justify-between rounded-md px-3 py-2.5 text-sm font-bold text-navy/80 hover:bg-cream hover:text-gold-dark transition">{{ $other->name }} <span aria-hidden="true">&rarr;</span></a></li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>
@endsection
