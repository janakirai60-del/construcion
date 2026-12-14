Thank you, {{ $inquiry->name }}.
========================{{ str_repeat('=', strlen($inquiry->name)) }}

@if($type === 'quote')
We have received your quote request for {{ $inquiry->service_type }}@if($inquiry->location) in {{ $inquiry->location }}@endif. A project consultant will review your project details and contact you within 24 hours (one business day).
@else
We have received your message and a member of our team will reply within one business day.
@endif

Reference: {{ $type === 'quote' ? 'Quote request' : 'Contact message' }} #{{ $inquiry->id }} submitted {{ $inquiry->created_at?->format('d F Y') }}.

@if($type === 'quote')
Your submission:
- Service: {{ $inquiry->service_type }}
- Estimated budget: {{ $inquiry->budget_range ?: 'Not provided' }}
- Project location: {{ $inquiry->location ?: 'Not provided' }}
@endif

Need to add anything urgently? Call us on {{ config('mandala.phone') }} or email {{ config('mandala.email') }}.

— Mandala Construction
