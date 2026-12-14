<footer class="bg-navy-deep text-white-50">
    <div class="diagonal-stripes" style="height: 10px;"></div>
    <div class="container py-5">
        <div class="row g-5 py-3">
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="d-flex align-items-center justify-content-center bg-navy rounded-1 border border-white border-opacity-10 flex-shrink-0" style="width: 48px; height: 48px;">
                        <svg width="32" height="32" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                            <rect x="4" y="4" width="32" height="32" stroke="#F5B301" stroke-width="2"/>
                            <rect x="10" y="10" width="20" height="20" stroke="#F5B301" stroke-width="1.4" transform="rotate(45 20 20)"/>
                            <path d="M13 27V15l7 7 7-7v12" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span style="line-height: 1.15;">
                        <span class="d-block text-white text-uppercase" style="font-size: 19px; letter-spacing: 0.08em; font-weight: 800;">Mandala</span>
                        <span class="d-block text-gold-light text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.34em;">Construction</span>
                    </span>
                </a>
                <p class="mt-4" style="font-size: 14px; line-height: 1.7;">{{ config('mandala.description') }}</p>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ config('mandala.socials.facebook') }}" target="_blank" rel="noopener" class="social-btn" aria-label="Facebook">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2-.1-2 0-3.4 1.2-3.4 3.5V11H8.5v3H11v7h2.5z"/></svg>
                    </a>
                    <a href="{{ config('mandala.socials.instagram') }}" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="{{ config('mandala.socials.linkedin') }}" target="_blank" rel="noopener" class="social-btn" aria-label="LinkedIn">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 9h4v12H3V9zm6 0h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21H9V9z"/></svg>
                    </a>
                    <a href="{{ config('mandala.socials.twitter') }}" target="_blank" rel="noopener" class="social-btn" aria-label="Twitter">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-7 8 8.2 12h-6.4l-5-7.3L6 22H2.9l7.5-8.6L2.5 2h6.6l4.5 6.6L18.9 2zm-1.1 18h1.8L7.1 3.9H5.2L17.8 20z"/></svg>
                    </a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h3 class="text-white text-uppercase fw-bold" style="font-size: 14px; letter-spacing: 0.14em;">Quick Links</h3>
                <div class="gold-rule my-3"></div>
                <ul class="list-unstyled d-grid gap-2" style="font-size: 14px;">
                    <li><a href="{{ route('about') }}" class="footer-link">About Us</a></li>
                    <li><a href="{{ route('services.index') }}" class="footer-link">Our Services</a></li>
                    <li><a href="{{ route('projects.index') }}" class="footer-link">Our Projects</a></li>
                    <li><a href="{{ route('team') }}" class="footer-link">Our Team</a></li>
                    <li><a href="{{ route('gallery') }}" class="footer-link">Project Gallery</a></li>
                    <li><a href="{{ route('blog.index') }}" class="footer-link">Blog &amp; Insights</a></li>
                    <li><a href="{{ route('quote') }}" class="footer-link">Request a Quote</a></li>
                    <li><a href="{{ route('contact') }}" class="footer-link">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h3 class="text-white text-uppercase fw-bold" style="font-size: 14px; letter-spacing: 0.14em;">Our Services</h3>
                <div class="gold-rule my-3"></div>
                <ul class="list-unstyled d-grid gap-2" style="font-size: 14px;">
                    @forelse($footerServices ?? [] as $service)
                        <li><a href="{{ route('services.show', $service) }}" class="footer-link">{{ $service->name }}</a></li>
                    @empty
                        <li><a href="{{ route('services.index') }}" class="footer-link">General Contracting</a></li>
                    @endforelse
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h3 class="text-white text-uppercase fw-bold" style="font-size: 14px; letter-spacing: 0.14em;">Contact Info</h3>
                <div class="gold-rule my-3"></div>
                <ul class="list-unstyled d-grid gap-3" style="font-size: 14px;">
                    <li class="d-flex gap-2">
                        <svg class="text-gold-light flex-shrink-0 mt-1" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        <span>{{ config('mandala.address') }}</span>
                    </li>
                    <li class="d-flex gap-2">
                        <svg class="text-gold-light flex-shrink-0 mt-1" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        <a href="{{ config('mandala.phone_href') }}" class="footer-link">{{ config('mandala.phone') }}</a>
                    </li>
                    <li class="d-flex gap-2">
                        <svg class="text-gold-light flex-shrink-0 mt-1" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        <a href="{{ config('mandala.email_href') }}" class="footer-link">{{ config('mandala.email') }}</a>
                    </li>
                    <li class="d-flex gap-2">
                        <svg class="text-gold-light flex-shrink-0 mt-1" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ config('mandala.hours') }}<br>Saturday: By Appointment</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="border-top border-white border-opacity-10">
        <div class="container py-4 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2" style="font-size: 13px;">
            <p class="mb-0">&copy; <span data-current-year>{{ date('Y') }}</span> {{ config('mandala.name') }}. All rights reserved.</p>
            <p class="mb-0 text-white-50">{{ config('mandala.license') }}</p>
        </div>
    </div>
</footer>
