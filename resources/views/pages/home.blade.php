@extends('layouts.bootstrap')

@section('title', 'Premium General Contractor — Building Landmarks. Engineering Trust.')
@section('meta_description', 'Mandala Construction — premium general contracting for commercial, residential and civil projects. 450+ projects delivered on time and on budget.')

@section('content')

{{-- ============ HERO BANNER ============ --}}
<header class="hero-section position-relative d-flex align-items-center text-white overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100">
        <img src="{{ config('mandala.hero_image') }}" alt="Mandala Construction building site at dusk" fetchpriority="high" decoding="async" class="w-100 h-100 object-fit-cover">
        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100"></div>
    </div>
    <div class="container position-relative py-5 my-lg-4">
        <div class="row">
            <div class="col-lg-9 col-xl-8">
                <span class="eyebrow eyebrow-light reveal">Premium General Contractor — Est. 2008</span>
                <h1 class="hero-title fw-bold text-white mt-4 reveal">
                    Building <span class="font-serif-display italic fw-semibold text-gold-light">Landmarks.</span><br>
                    Engineering <span class="text-gold">Trust.</span>
                </h1>
                <p class="lead text-white-50 mt-4 reveal" style="max-width: 640px;">
                    From commercial towers to bespoke residences, Mandala Construction delivers structurally flawless, beautifully finished projects — on schedule, within budget, and backed by an 18-year reputation.
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4 pt-2 reveal">
                    <a href="{{ route('quote') }}" class="btn btn-gold">
                        Get a Free Quote
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-light-custom">View Our Projects</a>
                </div>
                <div class="d-flex flex-wrap gap-4 gap-lg-5 mt-5 pt-3 reveal" style="font-size: 14px; font-weight: 700;">
                    <span class="d-inline-flex align-items-center gap-2">
                        <svg class="text-gold" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                        Licensed &amp; Insured
                    </span>
                    <span class="d-inline-flex align-items-center gap-2">
                        <svg class="text-gold" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        98% On-Time Delivery
                    </span>
                    <span class="d-inline-flex align-items-center gap-2">
                        <svg class="text-gold" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                        {{ config('mandala.stats.1.value') }}{{ config('mandala.stats.1.suffix') }} {{ config('mandala.stats.1.label') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="diagonal-stripes position-absolute bottom-0 start-0 w-100" style="height: 10px;"></div>
</header>

{{-- ============ COMPANY INTRODUCTION ============ --}}
<section class="py-5 my-lg-4" id="about">
    <div class="container py-lg-4">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <div class="frame-gold me-3 mb-3">
                    <img src="{{ config('mandala.about_image') }}" alt="Architects reviewing blueprints" loading="lazy" decoding="async" class="img-fluid rounded-2 shadow-lg w-100 position-relative" style="aspect-ratio: 4/3; object-fit: cover;">
                </div>
                <div class="d-inline-flex flex-column bg-navy text-white rounded-2 px-4 py-3 shadow-lg position-relative float-end me-4" style="margin-top: -56px;">
                    <span class="text-gold-light fw-bold" style="font-size: 34px; line-height: 1;">{{ config('mandala.stats.0.value') }}{{ config('mandala.stats.0.suffix') }}</span>
                    <span class="text-uppercase text-white-50 fw-bold" style="font-size: 11px; letter-spacing: 0.18em;">Years of Excellence</span>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="col-lg-6 reveal">
                <span class="eyebrow">About Mandala Construction</span>
                <h2 class="h1 fw-bold mt-3" style="line-height: 1.15;">A Builder&rsquo;s Reputation Is Built One Project at a Time</h2>
                <p class="mt-4 text-navy-muted" style="line-height: 1.75;">
                    Founded in 2008, Mandala Construction has grown from a specialist contracting firm into one of the region&rsquo;s most trusted build partners — without ever compromising the discipline that earned us that trust.
                </p>
                <ul class="list-unstyled d-grid gap-3 mt-4">
                    @foreach(['In-house architects, engineers &amp; certified site crews', 'Transparent weekly reporting on cost, programme &amp; safety', '10-year structural warranty on every completed project', 'Zero lost-time incidents across 2.4M man-hours'] as $point)
                        <li class="d-flex gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-gold bg-opacity-15 text-gold-dark flex-shrink-0 mt-1" style="width: 26px; height: 26px;">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            </span>
                            <span class="fw-semibold text-navy">{!! $point !!}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex flex-wrap align-items-center gap-4 mt-5">
                    <a href="{{ route('about') }}" class="btn btn-navy">More About Us</a>
                    <div>
                        <p class="font-serif-display italic fs-4 text-navy mb-0">Arjun Mandala</p>
                        <p class="text-uppercase text-gold-dark fw-bold mb-0" style="font-size: 11px; letter-spacing: 0.18em;">Founder &amp; Managing Director</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $serviceIcons = [
        'building' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a1 1 0 011-1h8a1 1 0 011 1v16M15 9h4a1 1 0 011 1v11M8 7h2m-2 4h2m-2 4h2m5-6h2m-2 4h2"/>',
        'drafting' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.5 19.213l-4.5 1.125 1.125-4.5L16.863 3.487zM12 8.25l3.75 3.75"/>',
        'tools' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085"/>',
        'crane' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5m0 0l14 4m-14-4h4m10 4l-6 8m6-8v6m-6 2h6"/>',
        'interior' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5 9.5V21h14V9.5M9 21v-6h6v6"/>',
        'clipboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M15 4.5H9m6 0a1.5 1.5 0 011.5-1.5h.75A1.5 1.5 0 0118.75 4.5v.75m-9.75 0A1.5 1.5 0 007.5 3h-.75A1.5 1.5 0 005.25 4.5v.75M6 20.25h12a1.5 1.5 0 001.5-1.5V5.25A1.5 1.5 0 0018 3.75H6a1.5 1.5 0 00-1.5 1.5v13.5A1.5 1.5 0 006 20.25z"/>',
    ];
@endphp

{{-- ============ SERVICES ============ --}}
<section class="bg-cream py-5" id="services">
    <div class="container py-lg-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center reveal">
                <span class="eyebrow eyebrow-center">What We Do</span>
                <h2 class="h1 fw-bold mt-3">Construction Services, Delivered End to End</h2>
                <p class="text-navy-muted mt-3 mx-auto" style="max-width: 620px; line-height: 1.75;">One accountable partner from first sketch to final handover — design, engineering, contracting and project management under a single roof.</p>
            </div>
        </div>
        <div class="row g-4 mt-4">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="service-card lift-card card h-100 border border-navy border-opacity-10 rounded-2 shadow-sm">
                        <div class="service-bar"></div>
                        <div class="card-body p-4 p-lg-4 d-flex flex-column">
                            <div class="service-icon">
                                <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $serviceIcons[$service->icon] ?? $serviceIcons['building'] !!}</svg>
                            </div>
                            <h3 class="h5 fw-bold mt-4">{{ $service->name }}</h3>
                            <p class="text-navy-muted flex-grow-1" style="line-height: 1.7;">{{ $service->short_description }}</p>
                            <a href="{{ route('services.show', $service) }}" class="d-inline-flex align-items-center gap-2 text-gold-dark fw-bold text-uppercase text-decoration-none mt-3 stretched-link service-link" style="font-size: 13px; letter-spacing: 0.06em;">
                                Learn More
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-navy-muted fw-semibold text-center">Our services are being updated. Please contact us for details.</p></div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ FEATURED PROJECTS ============ --}}
<section class="py-5" id="projects">
    <div class="container py-lg-4">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-4 reveal">
            <div style="max-width: 620px;">
                <span class="eyebrow">Featured Work</span>
                <h2 class="h1 fw-bold mt-3 mb-0">Projects That Define Our Reputation</h2>
                <p class="text-navy-muted mt-3 mb-0">A selection of recent completions across commercial, residential, industrial and public sectors.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-navy">All Projects</a>
        </div>
        <div class="row g-4 mt-4">
            @forelse($featuredProjects as $project)
                <div class="col-md-6 col-lg-4 reveal">
                    <article class="lift-card card h-100 border border-navy border-opacity-10 rounded-2 overflow-hidden shadow-sm">
                        <div class="img-zoom position-relative">
                            <img src="{{ $project->image_url }}" alt="{{ $project->title }}" loading="lazy" class="card-img-top" style="aspect-ratio: 16/10; object-fit: cover;">
                            <span class="gold-angle bg-gold text-navy position-absolute top-0 start-0 mt-3 px-3 py-1 text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em;">{{ $project->category }}</span>
                            @if($project->status === 'Ongoing')
                                <span class="bg-navy text-white position-absolute top-0 end-0 mt-3 me-3 px-2 py-1 rounded-1 text-uppercase fw-bold" style="font-size: 11px;">Ongoing</span>
                            @endif
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="text-navy-muted fw-bold mb-2 d-flex align-items-center gap-1" style="font-size: 13px;">
                                <svg class="text-gold-dark" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                {{ $project->location }} @if($project->year) &middot; {{ $project->year }} @endif
                            </p>
                            <h3 class="h5 fw-bold">
                                <a href="{{ route('projects.show', $project) }}" class="text-navy text-decoration-none stretched-link project-title-link">{{ $project->title }}</a>
                            </h3>
                            <p class="text-navy-muted flex-grow-1" style="font-size: 14px; line-height: 1.7;">{{ \Illuminate\Support\Str::limit(strip_tags($project->description ?? $project->title), 140) }}</p>
                        </div>
                        <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center px-4 py-3">
                            <span class="text-navy-muted fw-semibold" style="font-size: 13px;">{{ $project->area_display ?? '' }}</span>
                            <span class="text-gold-dark fw-bold text-uppercase" style="font-size: 12px; letter-spacing: 0.06em;">{{ $project->budget_display ?? '' }}</span>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><p class="text-navy-muted fw-semibold">Featured projects coming soon.</p></div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ WHY CHOOSE US ============ --}}
<section class="blueprint-bg py-5 text-white" id="why-us">
    <div class="container py-lg-4">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <span class="eyebrow eyebrow-light">Why Choose Us</span>
                <h2 class="h1 fw-bold mt-3 text-white" style="line-height: 1.15;">The Mandala Standard: Quality You Can Audit</h2>
                <p class="text-white-50 mt-3" style="line-height: 1.75;">Every Mandala site runs on documented systems — not promises. You see the programme, the costs and the safety record, every single week.</p>
                <div class="row g-3 mt-4">
                    @foreach([
                        ['On-Time, On-Budget', '98% of projects delivered within agreed programme and budget tolerance.'],
                        ['Safety Above All', 'ISO-aligned safety management with toolbox talks and audits on every site, daily.'],
                        ['Premium Materials', 'Certified suppliers and full materials traceability from quarry to final finish.'],
                        ['Dedicated Teams', 'A named project manager and engineer accountable for your build, start to finish.'],
                    ] as [$heading, $text])
                        <div class="col-sm-6">
                            <div class="feature-box h-100">
                                <span class="gold-rule d-block"></span>
                                <h3 class="h6 fw-bold text-white mt-3">{{ $heading }}</h3>
                                <p class="text-white-50 mb-0" style="font-size: 14px; line-height: 1.65;">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6 reveal">
                <div class="position-relative">
                    <div class="img-zoom rounded-2 shadow-lg">
                        <img src="{{ $gallery->first()?->image_url ?? config('mandala.about_image') }}" alt="Mandala construction crew on site" loading="lazy" decoding="async" class="img-fluid w-100 rounded-2" style="aspect-ratio: 4/3; object-fit: cover;">
                    </div>
                    <div class="position-absolute bottom-0 start-0 m-3 bg-gold text-navy rounded-2 px-4 py-3 shadow-lg">
                        <p class="fw-bold mb-0" style="font-size: 15px;">Licensed, Insured &amp; Bonded</p>
                        <p class="mb-0" style="font-size: 12px; font-weight: 600;">{{ config('mandala.license') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ STATISTICS ============ --}}
<section class="stat-band py-5" aria-label="Company statistics">
    <div class="container py-lg-3">
        <div class="row g-4 text-center">
            @foreach(config('mandala.stats') as $stat)
                <div class="col-6 col-lg-3 reveal">
                    <p class="fw-bold text-navy mb-1" style="font-size: clamp(2.2rem, 4vw, 3.2rem); line-height: 1;"><span data-counter="{{ $stat['value'] }}">0</span><span>{{ $stat['suffix'] }}</span></p>
                    <p class="text-uppercase fw-bold text-navy text-opacity-75 mb-0" style="font-size: 12px; letter-spacing: 0.16em;">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ WORKING PROCESS ============ --}}
<section class="bg-cream py-5" id="process">
    <div class="container py-lg-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center reveal">
                <span class="eyebrow eyebrow-center">How We Work</span>
                <h2 class="h1 fw-bold mt-3">From First Call to Final Key — Four Steps</h2>
                <p class="text-navy-muted mt-3 mx-auto" style="max-width: 620px; line-height: 1.75;">A proven delivery process refined over {{ config('mandala.stats.1.value') }}{{ config('mandala.stats.1.suffix') }} projects, designed to remove surprises from your build.</p>
            </div>
        </div>
        <div class="row g-4 mt-4">
            @foreach([
                ['01', 'Consultation & Estimate', 'We listen, visit your site and provide a transparent, itemised estimate — no obligation.'],
                ['02', 'Design & Planning', 'Architectural drawings, engineering and permits handled by our in-house team.'],
                ['03', 'Construction', 'Certified crews build to programme with weekly photo, cost and safety reporting.'],
                ['04', 'Handover & Warranty', 'Snag-free handover, full documentation and a 10-year structural warranty.'],
            ] as [$num, $heading, $text])
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="process-card lift-card card h-100 bg-white border border-navy border-opacity-10 rounded-2 shadow-sm p-4">
                        <div class="card-body">
                            <span class="font-serif-display italic fw-bold text-gold" style="font-size: 52px; line-height: 1;">{{ $num }}</span>
                            <h3 class="h5 fw-bold mt-3">{{ $heading }}</h3>
                            <p class="text-navy-muted mb-0" style="font-size: 14px; line-height: 1.7;">{{ $text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="blueprint-bg py-5 text-white" id="testimonials">
    <div class="container py-lg-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center reveal">
                <span class="eyebrow eyebrow-light eyebrow-center">Client Testimonials</span>
                <h2 class="h1 fw-bold mt-3 text-white">Trusted by Developers, Institutions &amp; Families</h2>
                <p class="text-white-50 mt-3 mx-auto" style="max-width: 620px; line-height: 1.75;">Real feedback from the clients who trusted us with their most important buildings.</p>
            </div>
        </div>

        <div class="row justify-content-center mt-5 reveal">
            <div class="col-lg-10">
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="hover">
                    <div class="carousel-inner rounded-2">
                        @forelse($testimonials as $testimonial)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <figure class="testimonial-card card border-0 rounded-2 shadow-lg mx-auto text-center">
                                    <div class="card-body p-4 p-md-5">
                                        <div class="d-flex justify-content-center gap-1 text-gold">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg width="20" height="20" class="{{ $i <= $testimonial->rating ? 'text-gold' : 'text-navy opacity-25' }}" fill="currentColor" viewBox="0 0 24 24"><path d="M11.48 3.5a.56.56 0 011.04 0l2.13 5.11a.56.56 0 00.47.35l5.52.44c.5.04.7.66.32.99l-4.2 3.6a.56.56 0 00-.18.56l1.28 5.38a.56.56 0 01-.84.61l-4.72-2.88a.56.56 0 00-.59 0L6.98 20.54a.56.56 0 01-.84-.61l1.28-5.39a.56.56 0 00-.18-.56l-4.2-3.6a.56.56 0 01.32-.99l5.52-.44a.56.56 0 00.47-.35L11.48 3.5z"/></svg>
                                            @endfor
                                        </div>
                                        <blockquote class="fs-5 fw-semibold text-navy mt-4 mb-0" style="line-height: 1.65;">&ldquo;{{ $testimonial->content }}&rdquo;</blockquote>
                                        <figcaption class="d-flex align-items-center justify-content-center gap-3 mt-4 pt-2">
                                            @if($testimonial->avatar)
                                                <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->name }}" loading="lazy" decoding="async" class="rounded-circle object-fit-cover border border-3 border-warning" style="width: 56px; height: 56px;">
                                            @endif
                                            <span class="text-start">
                                                <span class="d-block fw-bold text-navy">{{ $testimonial->name }}</span>
                                                <span class="d-block text-gold-dark fw-semibold" style="font-size: 14px;">{{ $testimonial->role }}</span>
                                            </span>
                                        </figcaption>
                                    </div>
                                </figure>
                            </div>
                        @empty
                            <div class="carousel-item active"><p class="text-white-50 fw-semibold text-center py-5">Testimonials coming soon.</p></div>
                        @endforelse
                    </div>

                    @if($testimonials->count() > 1)
                        <div class="carousel-indicators mt-4">
                            @foreach($testimonials as $testimonial)
                                <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}" aria-label="Testimonial {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-center align-items-center gap-3 mt-3 carousel-controls">
                            <button class="btn-carousel" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev" aria-label="Previous testimonial">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12l7.5-7.5M3 12h18"/></svg>
                            </button>
                            <button class="btn-carousel" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next" aria-label="Next testimonial">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ BLOG PREVIEW ============ --}}
<section class="py-5 bg-white" id="blog">
    <div class="container py-lg-4">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-4 reveal">
            <div style="max-width: 620px;">
                <span class="eyebrow">From the Blog</span>
                <h2 class="h1 fw-bold mt-3 mb-0">Latest Insights &amp; Company News</h2>
                <p class="text-navy-muted mt-3 mb-0">Practical guides for owners and developers, plus stories from our sites.</p>
            </div>
            <a href="{{ route('blog.index') }}" class="btn btn-navy">All Articles</a>
        </div>
        <div class="row g-4 mt-4">
            @forelse($latestPosts as $post)
                <div class="col-md-6 col-lg-4 reveal">
                    <article class="lift-card card h-100 border-0 shadow-sm rounded-2 overflow-hidden">
                        <div class="img-zoom position-relative">
                            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" class="card-img-top" style="aspect-ratio: 16/10; object-fit: cover;">
                            <span class="gold-angle bg-gold text-navy position-absolute top-0 start-0 mt-3 px-3 py-1 text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.06em;">{{ $post->category }}</span>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="text-navy-muted fw-bold text-uppercase mb-2" style="font-size: 12px; letter-spacing: 0.08em;">
                                {{ $post->published_at?->format('d M Y') }} &middot; {{ $post->reading_time }} min read
                            </p>
                            <h3 class="h5 fw-bold">
                                <a href="{{ route('blog.show', $post) }}" class="text-navy text-decoration-none stretched-link">{{ $post->title }}</a>
                            </h3>
                            <p class="text-navy-muted flex-grow-1" style="font-size: 14px; line-height: 1.7;">{{ \Illuminate\Support\Str::limit($post->excerpt, 130) }}</p>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><p class="text-navy-muted fw-semibold">New articles are on the way.</p></div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ CONTACT ============ --}}
<section class="py-5" id="contact">
    <div class="container py-lg-4">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center reveal">
                <span class="eyebrow eyebrow-center">Get in Touch</span>
                <h2 class="h1 fw-bold mt-3">Have a Project in Mind? Let&rsquo;s Talk.</h2>
                <p class="text-navy-muted mt-3 mx-auto" style="max-width: 620px; line-height: 1.75;">Send us a message or request a formal quotation — a Mandala consultant will reply within one business day.</p>
            </div>
        </div>

        <div class="row g-4 g-lg-5">
            <div class="col-lg-4 reveal">
                <div class="d-grid gap-3">
                    <div class="d-flex gap-3 border border-navy border-opacity-10 rounded-2 bg-cream p-4">
                        <span class="contact-info-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        </span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Head Office</h3>
                            <p class="text-navy-muted mb-0" style="font-size: 14px; line-height: 1.6;">{{ config('mandala.address') }}</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 border border-navy border-opacity-10 rounded-2 bg-cream p-4">
                        <span class="contact-info-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        </span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Call Us</h3>
                            <p class="mb-0" style="font-size: 14px;"><a href="{{ config('mandala.phone_href') }}" class="text-navy fw-bold text-decoration-none">{{ config('mandala.phone') }}</a></p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 border border-navy border-opacity-10 rounded-2 bg-cream p-4">
                        <span class="contact-info-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        </span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Email Us</h3>
                            <p class="mb-0" style="font-size: 14px;"><a href="{{ config('mandala.email_href') }}" class="text-navy fw-bold text-decoration-none">{{ config('mandala.email') }}</a></p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 border border-navy border-opacity-10 rounded-2 bg-cream p-4">
                        <span class="contact-info-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Working Hours</h3>
                            <p class="text-navy-muted mb-0" style="font-size: 14px; line-height: 1.6;">{{ config('mandala.hours') }}<br>Saturday: By Appointment</p>
                        </div>
                    </div>
                    <div class="blueprint-bg rounded-2 p-4">
                        <h3 class="h6 fw-bold text-white mb-2">Need a Formal Estimate?</h3>
                        <p class="text-white-50 mb-3" style="font-size: 14px; line-height: 1.65;">Give us the project details and receive a transparent, itemised quotation within 2 business days.</p>
                        <a href="{{ route('quote') }}" class="btn btn-gold">Request a Quote</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 reveal">
                <form method="POST" action="{{ route('contact.store') }}" data-bootstrap-validate novalidate class="border border-navy border-opacity-10 rounded-2 shadow-sm bg-white p-4 p-md-5 h-100">
                    @csrf
                    <input type="hidden" name="form_started_at" value="{{ time() }}">
                    <div class="position-absolute overflow-hidden" style="left: -9999px; top: auto; width: 1px; height: 1px;" aria-hidden="true">
                        <label>Company Website<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <h3 class="h4 fw-bold">Send Us a Message</h3>
                    <div class="gold-rule mt-2 mb-4"></div>

                    @if($errors->any())
                        <div class="alert alert-danger fw-semibold" role="alert">Please correct the highlighted fields and try again.</div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="home-name" class="form-label fw-bold text-navy text-uppercase" style="font-size: 12px; letter-spacing: 0.04em;">Full Name *</label>
                            <input id="home-name" name="name" type="text" required maxlength="120" value="{{ old('name') }}" placeholder="Your full name" class="form-control @error('name') is-invalid @enderror">
                            @error('name')<div class="invalid-feedback d-block fw-semibold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="home-email" class="form-label fw-bold text-navy text-uppercase" style="font-size: 12px; letter-spacing: 0.04em;">Email Address *</label>
                            <input id="home-email" name="email" type="email" required maxlength="160" value="{{ old('email') }}" placeholder="you@example.com" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback d-block fw-semibold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="home-phone" class="form-label fw-bold text-navy text-uppercase" style="font-size: 12px; letter-spacing: 0.04em;">Phone Number *</label>
                            <input id="home-phone" name="phone" type="tel" required maxlength="40" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')<div class="invalid-feedback d-block fw-semibold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="home-subject" class="form-label fw-bold text-navy text-uppercase" style="font-size: 12px; letter-spacing: 0.04em;">Subject *</label>
                            <input id="home-subject" name="subject" type="text" required maxlength="160" value="{{ old('subject') }}" placeholder="How can we help?" class="form-control @error('subject') is-invalid @enderror">
                            @error('subject')<div class="invalid-feedback d-block fw-semibold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="home-message" class="form-label fw-bold text-navy text-uppercase" style="font-size: 12px; letter-spacing: 0.04em;">Your Message *</label>
                            <textarea id="home-message" name="message" required minlength="10" maxlength="5000" rows="6" placeholder="Tell us about your enquiry (minimum 10 characters)..." class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback d-block fw-semibold">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12 d-flex flex-wrap align-items-center gap-3 pt-1">
                            <button type="submit" class="btn btn-gold">
                                Send Message
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                            </button>
                            <span class="text-navy-muted" style="font-size: 13px;">Stored securely &amp; used only to respond to this enquiry.</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="bg-gold py-5">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4 reveal">
            <div class="col-lg-8 text-center text-lg-start">
                <h2 class="h2 fw-bold text-navy mb-2">Have a Project in Mind?</h2>
                <p class="text-navy text-opacity-75 fw-semibold mb-0">Get a transparent, itemised estimate within 2 business days. No obligation, no pressure — just expert advice.</p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap justify-content-center justify-content-lg-end gap-3">
                <a href="{{ route('quote') }}" class="btn btn-navy">Request a Quote</a>
                <a href="{{ config('mandala.phone_href') }}" class="btn btn-outline-dark fw-bold text-uppercase" style="letter-spacing: 0.04em; font-size: 14px; padding: 0.75rem 1.6rem;">{{ config('mandala.phone') }}</a>
            </div>
        </div>
    </div>
</section>

@endsection
