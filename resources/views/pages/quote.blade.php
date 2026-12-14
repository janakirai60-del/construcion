@extends('layouts.app')

@section('title', 'Get a Free Quote')
@section('meta_description', 'Request a free, itemised construction quotation from Mandala Construction. Response within 2 business days.')

@section('content')
<x-page-hero title="Get a Free Quote" eyebrow="Request an Estimate"
    subtitle="Tell us about your project and receive a transparent, itemised estimate within two business days — completely free and without obligation." />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-3 gap-5 mb-10">
            @foreach([
                ['1', 'Submit Details', 'Complete the form in under two minutes.'],
                ['2', 'Consultant Review', 'A Mandala consultant reviews scope and calls if needed.'],
                ['3', 'Itemised Estimate', 'Receive a clear, line-by-line quotation in 2 business days.'],
            ] as [$num, $h, $t])
                <div class="reveal rounded-md border border-navy/10 bg-cream/70 p-6 text-center">
                    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-gold font-serif-display italic text-xl font-bold text-white">{{ $num }}</span>
                    <h3 class="mt-3 font-extrabold text-navy">{{ $h }}</h3>
                    <p class="mt-1.5 text-sm text-navy-muted leading-relaxed">{{ $t }}</p>
                </div>
            @endforeach
        </div>

        @if($whatsappLink = \App\Services\WhatsAppService::companyLink('Hi Mandala Construction, I would like a quote for my project.'))
            <div class="reveal mb-10 rounded-md border border-navy/10 bg-cream/70 p-6 text-center">
                <h3 class="font-extrabold text-navy">Prefer to Talk First?</h3>
                <p class="mt-1 text-sm leading-relaxed text-navy-muted">Message us on WhatsApp with your project details and we will reply during working hours.</p>
                <a href="{{ $whatsappLink }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center justify-center rounded-md bg-[#25D366] px-5 py-2.5 text-sm font-extrabold uppercase tracking-wider text-white hover:bg-[#1eb857] transition">Chat on WhatsApp</a>
            </div>
        @endif

        <form method="POST" action="{{ route('quote.store') }}" class="reveal rounded-md border border-navy/10 bg-white p-7 sm:p-10 shadow-sm">
            @csrf
            <input type="hidden" name="form_started_at" value="{{ time() }}">
            <div class="absolute -left-[9999px] top-auto w-px h-px overflow-hidden" aria-hidden="true">
                <label>Company Website<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label>
            </div>
            <h2 class="text-2xl font-extrabold text-navy">Project Details</h2>
            <div class="gold-rule mt-3"></div>

            @if($errors->any())
                <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">Please correct the highlighted fields and try again.</div>
            @endif

            <div class="mt-7 grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="form-label">Full Name *</label>
                    <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name') }}" placeholder="Your full name" class="form-input">
                    @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="form-label">Phone Number *</label>
                    <input id="phone" name="phone" type="tel" required maxlength="40" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" class="form-input">
                    @error('phone')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="form-label">Email Address *</label>
                    <input id="email" name="email" type="email" required maxlength="160" value="{{ old('email') }}" placeholder="you@example.com" class="form-input">
                    @error('email')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="service_type" class="form-label">Service Required *</label>
                    <select id="service_type" name="service_type" required class="form-input">
                        <option value="">Select a service...</option>
                        @foreach($services as $service)
                            <option value="{{ $service->name }}" {{ old('service_type', request('service')) === $service->name ? 'selected' : '' }}>{{ $service->name }}</option>
                        @endforeach
                    </select>
                    @error('service_type')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="budget_range" class="form-label">Estimated Budget *</label>
                    <select id="budget_range" name="budget_range" required class="form-input">
                        <option value="">Select a range...</option>
                        @foreach(config('mandala.budget_ranges') as $range)
                            <option value="{{ $range }}" {{ old('budget_range') === $range ? 'selected' : '' }}>{{ $range }}</option>
                        @endforeach
                    </select>
                    @error('budget_range')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="preferred_date" class="form-label">Preferred Start Date</label>
                    <input id="preferred_date" name="preferred_date" type="date" min="{{ date('Y-m-d') }}" value="{{ old('preferred_date') }}" class="form-input">
                    @error('preferred_date')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="location" class="form-label">Project Location *</label>
                    <input id="location" name="location" type="text" required maxlength="160" value="{{ old('location') }}" placeholder="City / site address" class="form-input">
                    @error('location')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="message" class="form-label">Project Description *</label>
                    <textarea id="message" name="message" required minlength="20" maxlength="5000" rows="6" placeholder="Describe your project — size, scope, timeline and anything else that matters (minimum 20 characters)..." class="form-input resize-y">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-5">
                <button type="submit" class="btn-gold">Submit Quote Request</button>
                <p class="text-[13px] text-navy-muted max-w-sm">By submitting, you agree to be contacted about this enquiry. Your data is never sold or shared.</p>
            </div>
        </form>
    </div>
</section>
@endsection
