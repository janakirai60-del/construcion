@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Contact Mandala Construction — phone, email, office address and hours. We reply within one business day.')

@section('content')
<x-page-hero title="Contact Us" eyebrow="Get in Touch"
    subtitle="Questions about a project, a career or a partnership? Send us a message and a member of our team will reply within one business day." />

<section class="py-16 lg:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[1fr_1.5fr] gap-12">
        <aside class="space-y-5">
            <div class="reveal flex gap-4 rounded-md border border-navy/10 bg-cream/70 p-6">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-sm bg-navy text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                </span>
                <div>
                    <h3 class="font-extrabold text-navy">Head Office</h3>
                    <p class="mt-1 text-sm leading-relaxed text-navy-muted">{{ config('mandala.address') }}</p>
                </div>
            </div>
            <div class="reveal flex gap-4 rounded-md border border-navy/10 bg-cream/70 p-6">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-sm bg-navy text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                </span>
                <div>
                    <h3 class="font-extrabold text-navy">Call Us</h3>
                    <p class="mt-1 text-sm text-navy-muted"><a href="{{ config('mandala.phone_href') }}" class="font-bold text-navy hover:text-gold-dark transition">{{ config('mandala.phone') }}</a></p>
                </div>
            </div>
            <div class="reveal flex gap-4 rounded-md border border-navy/10 bg-cream/70 p-6">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-sm bg-navy text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                </span>
                <div>
                    <h3 class="font-extrabold text-navy">Email Us</h3>
                    <p class="mt-1 text-sm text-navy-muted"><a href="{{ config('mandala.email_href') }}" class="font-bold text-navy hover:text-gold-dark transition">{{ config('mandala.email') }}</a></p>
                </div>
            </div>
            <div class="reveal flex gap-4 rounded-md border border-navy/10 bg-cream/70 p-6">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-sm bg-navy text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <div>
                    <h3 class="font-extrabold text-navy">Working Hours</h3>
                    <p class="mt-1 text-sm leading-relaxed text-navy-muted">{{ config('mandala.hours') }}<br>Saturday: By Appointment<br>Sunday: Closed</p>
                </div>
            </div>
            <div class="reveal blueprint-bg rounded-md p-6">
                <h3 class="font-extrabold text-white">Need an Estimate?</h3>
                <p class="mt-2 text-sm text-white/75 leading-relaxed">Skip the form queue — send project details for a formal, itemised quotation.</p>
                <a href="{{ route('quote') }}" class="btn-gold mt-4">Request a Quote</a>
            </div>
            @if($whatsappLink = \App\Services\WhatsAppService::companyLink('Hi Mandala Construction, I have a question about a construction project.'))
                <div class="reveal flex gap-4 rounded-md border border-green-200 bg-green-50 p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-sm bg-[#25D366] text-white">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3C9.4 3 4 8.4 4 15c0 2.4.7 4.6 2 6.5L4 29l7.7-2c1.3.7 2.8 1 4.3 1 6.6 0 12-5.4 12-12S22.6 3 16 3zm5.9 17.1c-.2.7-1.4 1.2-1.9 1.3-.5.1-1.1.1-1.7-.1-.4-.1-.9-.3-1.6-.6-2.7-1.2-4.5-3.9-4.6-4.1-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6-.4.5c-.1.2-.3.4-.1.7.2.3.8 1.3 1.7 2.1 1.2 1.1 2.2 1.4 2.5 1.5.3.1.5.1.7-.1l1-1.2c.2-.3.4-.2.7-.1l2.1 1c.3.2.5.3.6.4 0 .1 0 .7-.2 1.4z"/></svg>
                    </span>
                    <div>
                        <h3 class="font-extrabold text-navy">WhatsApp Us</h3>
                        <p class="mt-1 text-sm leading-relaxed text-navy-muted">Prefer to chat? Message us on WhatsApp and we will reply during working hours.</p>
                        <a href="{{ $whatsappLink }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center justify-center rounded-md bg-[#25D366] px-5 py-2.5 text-sm font-extrabold uppercase tracking-wider text-white hover:bg-[#1eb857] transition">Chat on WhatsApp</a>
                    </div>
                </div>
            @endif
        </aside>

        <div class="reveal">
            <form method="POST" action="{{ route('contact.store') }}" class="rounded-md border border-navy/10 bg-white p-7 sm:p-9 shadow-sm">
                @csrf
                <input type="hidden" name="form_started_at" value="{{ time() }}">
                <div class="absolute -left-[9999px] top-auto w-px h-px overflow-hidden" aria-hidden="true">
                    <label>Company Website<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label>
                </div>
                <h2 class="text-2xl font-extrabold text-navy">Send Us a Message</h2>
                <div class="gold-rule mt-3"></div>

                @if($errors->any())
                    <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-800">
                        Please correct the highlighted fields and try again.
                    </div>
                @endif

                <div class="mt-7 grid sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="form-label">Full Name *</label>
                        <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name') }}" placeholder="Your full name" class="form-input">
                        @error('name')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="form-label">Email Address *</label>
                        <input id="email" name="email" type="email" required maxlength="160" value="{{ old('email') }}" placeholder="you@example.com" class="form-input">
                        @error('email')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input id="phone" name="phone" type="tel" required maxlength="40" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" class="form-input">
                        @error('phone')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="subject" class="form-label">Subject *</label>
                        <input id="subject" name="subject" type="text" required maxlength="160" value="{{ old('subject') }}" placeholder="How can we help?" class="form-input">
                        @error('subject')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="form-label">Your Message *</label>
                        <textarea id="message" name="message" required minlength="10" maxlength="5000" rows="6" placeholder="Tell us about your enquiry (minimum 10 characters)..." class="form-input resize-y">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1.5 text-sm font-bold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <button type="submit" class="btn-gold mt-7">Send Message</button>
                <p class="mt-4 text-[13px] text-navy-muted">Your details are stored securely and only used to respond to this enquiry.</p>
            </form>
        </div>
    </div>
</section>
@endsection
