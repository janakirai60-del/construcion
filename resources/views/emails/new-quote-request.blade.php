New quote request — Mandala Construction
========================================

Client: {{ $inquiry->name }} <{{ $inquiry->email }}>
Phone: {{ $inquiry->phone }}
Service: {{ $inquiry->service_type }}
Estimated budget: {{ $inquiry->budget_range ?: 'Not provided' }}
Project location: {{ $inquiry->location ?: 'Not provided' }}
Preferred start: {{ $inquiry->preferred_date?->format('d F Y') ?? 'Not provided' }}
Received: {{ $inquiry->created_at?->format('d F Y, H:i') }}

Project description:
{{ $inquiry->message ?: 'No description provided.' }}

View in admin: {{ route('admin.quotes.show', $inquiry) }}
