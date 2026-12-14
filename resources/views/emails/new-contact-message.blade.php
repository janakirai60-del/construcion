New website enquiry — Mandala Construction
==========================================

From: {{ $inquiry->name }} <{{ $inquiry->email }}>
Phone: {{ $inquiry->phone ?: 'Not provided' }}
Subject: {{ $inquiry->subject }}
Received: {{ $inquiry->created_at?->format('d F Y, H:i') }}

Message:
{{ $inquiry->message }}

View in admin: {{ route('admin.messages.show', $inquiry) }}
