<footer class="bg-navy-deep text-white/80">
    <div class="diagonal-stripes h-2.5"></div>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center bg-navy rounded-sm border border-white/10">
                        <svg class="h-8 w-8" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                            <rect x="4" y="4" width="32" height="32" stroke="#F5B301" stroke-width="2"/>
                            <rect x="10" y="10" width="20" height="20" stroke="#F5B301" stroke-width="1.4" transform="rotate(45 20 20)"/>
                            <path d="M13 27V15l7 7 7-7v12" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[19px] font-extrabold tracking-[0.08em] text-white uppercase">Mandala</span>
                        <span class="block text-[11px] font-bold tracking-[0.34em] text-gold-light uppercase">Construction</span>
                    </span>
                </a>
                <p class="mt-5 text-sm leading-relaxed">{{ config('mandala.description') }}</p>
                <div class="mt-6 flex gap-3">
                    <a href="{{ config('mandala.socials.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-10 w-10 items-center justify-center rounded-sm bg-white/10 hover:bg-gold hover:text-navy transition">
                        <svg class="h-4.5 w-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2-.1-2 0-3.4 1.2-3.4 3.5V11H8.5v3H11v7h2.5z"/></svg>
                    </a>
                    <a href="{{ config('mandala.socials.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-10 w-10 items-center justify-center rounded-sm bg-white/10 hover:bg-gold hover:text-navy transition">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="{{ config('mandala.socials.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="flex h-10 w-10 items-center justify-center rounded-sm bg-white/10 hover:bg-gold hover:text-navy transition">
                        <svg class="h-4.5 w-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 9h4v12H3V9zm6 0h3.8v1.7h.1c.5-1 1.8-2 3.7-2 4 0 4.7 2.6 4.7 6V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21H9V9z"/></svg>
                    </a>
                    <a href="{{ config('mandala.socials.twitter') }}" target="_blank" rel="noopener" aria-label="Twitter" class="flex h-10 w-10 items-center justify-center rounded-sm bg-white/10 hover:bg-gold hover:text-navy transition">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-7 8 8.2 12h-6.4l-5-7.3L6 22H2.9l7.5-8.6L2.5 2h6.6l4.5 6.6L18.9 2zm-1.1 18h1.8L7.1 3.9H5.2L17.8 20z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-white font-extrabold tracking-[0.14em] uppercase text-sm">Quick Links</h3>
                <div class="gold-rule mt-3"></div>
                <ul class="mt-5 space-y-3 text-sm font-semibold">
                    <li><a href="{{ route('about') }}" class="hover:text-gold-light transition">About Us</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-gold-light transition">Our Services</a></li>
                    <li><a href="{{ route('projects.index') }}" class="hover:text-gold-light transition">Our Projects</a></li>
                    <li><a href="{{ route('team') }}" class="hover:text-gold-light transition">Our Team</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-gold-light transition">Project Gallery</a></li>
                    <li><a href="{{ route('blog.index') }}" class="hover:text-gold-light transition">Blog &amp; Insights</a></li>
                    <li><a href="{{ route('quote') }}" class="hover:text-gold-light transition">Request a Quote</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-gold-light transition">Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-extrabold tracking-[0.14em] uppercase text-sm">Our Services</h3>
                <div class="gold-rule mt-3"></div>
                <ul class="mt-5 space-y-3 text-sm font-semibold">
                    @forelse($footerServices ?? [] as $service)
                        <li><a href="{{ route('services.show', $service) }}" class="hover:text-gold-light transition">{{ $service->name }}</a></li>
                    @empty
                        <li><a href="{{ route('services.index') }}" class="hover:text-gold-light transition">General Contracting</a></li>
                    @endforelse
                </ul>
            </div>

            <div>
                <h3 class="text-white font-extrabold tracking-[0.14em] uppercase text-sm">Contact Info</h3>
                <div class="gold-rule mt-3"></div>
                <ul class="mt-5 space-y-4 text-sm">
                    <li class="flex gap-3">
                        <svg class="h-5 w-5 shrink-0 text-gold-light" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                        <span>{{ config('mandala.address') }}</span>
                    </li>
                    <li class="flex gap-3">
                        <svg class="h-5 w-5 shrink-0 text-gold-light" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                        <a href="{{ config('mandala.phone_href') }}" class="hover:text-gold-light transition">{{ config('mandala.phone') }}</a>
                    </li>
                    <li class="flex gap-3">
                        <svg class="h-5 w-5 shrink-0 text-gold-light" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                        <a href="{{ config('mandala.email_href') }}" class="hover:text-gold-light transition">{{ config('mandala.email') }}</a>
                    </li>
                    <li class="flex gap-3">
                        <svg class="h-5 w-5 shrink-0 text-gold-light" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ config('mandala.hours') }}<br>Saturday: By Appointment</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-[13px]">
            <p>&copy; {{ date('Y') }} {{ config('mandala.name') }}. All rights reserved.</p>
            <p class="text-white/60">{{ config('mandala.license') }}</p>
        </div>
    </div>
</footer>
