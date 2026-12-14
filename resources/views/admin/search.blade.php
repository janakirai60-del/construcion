@extends('layouts.admin')

@section('title', 'Search')

@section('content')
<span class="eyebrow">Admin</span>
<h1 class="mt-3 text-3xl font-extrabold text-navy">Search</h1>

<form method="GET" action="{{ route('admin.search') }}" class="mt-6 flex max-w-xl gap-3">
    <input type="search" name="q" value="{{ $query }}" minlength="2" required placeholder="Search projects, posts, services, messages…" class="form-input flex-1" autofocus>
    <button type="submit" class="btn-gold !py-3">Search</button>
</form>

@if($query !== '')
    <p class="mt-4 text-sm font-semibold text-navy-muted">{{ $total }} result{{ $total === 1 ? '' : 's' }} for “{{ $query }}”</p>

    @php($groups = [
        'Projects' => ['items' => $results['projects'], 'url' => fn ($item) => route('admin.projects.edit', $item), 'title' => fn ($item) => $item->title, 'sub' => fn ($item) => $item->category],
        'Blog Posts' => ['items' => $results['posts'], 'url' => fn ($item) => route('admin.blog.edit', $item), 'title' => fn ($item) => $item->title, 'sub' => fn ($item) => $item->category],
        'Services' => ['items' => $results['services'], 'url' => fn ($item) => route('admin.services.edit', $item), 'title' => fn ($item) => $item->name, 'sub' => fn ($item) => $item->slug],
        'Contact Messages' => ['items' => $results['messages'], 'url' => fn ($item) => route('admin.messages.show', $item), 'title' => fn ($item) => $item->name.' — '.$item->subject, 'sub' => fn ($item) => $item->email],
        'Quote Requests' => ['items' => $results['quotes'], 'url' => fn ($item) => route('admin.quotes.show', $item), 'title' => fn ($item) => $item->name.' — '.$item->service_type, 'sub' => fn ($item) => $item->email],
    ])

    <div class="mt-6 space-y-6">
        @foreach($groups as $label => $group)
            @if($group['items']->isNotEmpty())
                <section class="bg-white rounded-md border border-navy/10 shadow-sm overflow-hidden">
                    <h2 class="px-6 py-4 border-b border-navy/10 bg-cream/60 font-extrabold text-navy">{{ $label }}</h2>
                    <div class="divide-y divide-navy/8">
                        @foreach($group['items'] as $item)
                            <a href="{{ $group['url']($item) }}" class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-cream/50 transition">
                                <span>
                                    <span class="block font-bold text-navy">{{ $group['title']($item) }}</span>
                                    <span class="block text-sm text-navy-muted">{{ $group['sub']($item) }}</span>
                                </span>
                                <span class="font-extrabold text-gold-dark text-sm">Open &rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

        @if($total === 0)
            <p class="bg-white rounded-md border border-navy/10 shadow-sm px-6 py-10 text-center font-semibold text-navy-muted">No matches found. Try different keywords.</p>
        @endif
    </div>
@endif
@endsection
