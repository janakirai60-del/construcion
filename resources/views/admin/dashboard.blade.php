@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Admin Panel</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Dashboard</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Welcome back, {{ auth()->user()->name }}. Here is what needs your attention.</p>
    </div>
    <div class="flex flex-wrap gap-3">
        @if(auth()->user()->hasPermission('projects.manage'))
            <a href="{{ route('admin.projects.create') }}" class="btn-gold !py-3">New Project</a>
        @endif
        @if(auth()->user()->hasPermission('blog.manage'))
            <a href="{{ route('admin.blog.create') }}" class="btn-navy !py-3">Write Post</a>
        @endif
    </div>
</div>

<div class="mt-8 grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @foreach($stats as $stat)
        <a href="{{ $stat['url'] ?? '#' }}" class="block bg-white rounded-md border border-navy/10 border-t-4 border-t-gold p-6 shadow-sm hover:-translate-y-0.5 hover:shadow-md transition">
            <p class="text-3xl font-extrabold text-navy">{{ $stat['value'] }}</p>
            <p class="mt-1 text-[12px] font-extrabold uppercase tracking-widest text-navy-muted">{{ $stat['label'] }}</p>
        </a>
    @endforeach
</div>

@if(auth()->user()->hasPermission('enquiries.manage'))
    <section class="mt-8 bg-white rounded-md border border-navy/10 shadow-sm p-6 sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-extrabold text-navy">Enquiries — Last 6 Months</h2>
            <p class="text-sm font-semibold text-navy-muted">Contact messages + quote requests</p>
        </div>
        <div class="mt-6 flex h-40 items-end gap-3 sm:gap-5" role="img" aria-label="Enquiries chart: {{ collect($chart['values'])->sum() }} total in the last 6 months">
            @foreach($chart['labels'] as $i => $label)
                <div class="flex flex-1 flex-col items-center gap-2">
                    <span class="text-xs font-extrabold text-navy">{{ $chart['values'][$i] }}</span>
                    <div class="w-full max-w-12 rounded-t-sm bg-gold" style="height: {{ max(4, round($chart['values'][$i] / $chartMax * 120)) }}px;" title="{{ $label }}: {{ $chart['values'][$i] }} enquiries"></div>
                    <span class="text-xs font-bold uppercase tracking-wide text-navy-muted">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </section>

    @if($draftPosts > 0 || $featuredProjects > 0)
        <div class="mt-5 flex flex-wrap gap-3 text-sm font-bold">
            @if($draftPosts > 0)
                <a href="{{ route('admin.blog.index') }}" class="rounded-full bg-white border border-gold px-4 py-2 text-navy shadow-sm hover:bg-gold hover:text-navy transition">{{ $draftPosts }} draft post{{ $draftPosts === 1 ? '' : 's' }} awaiting publication</a>
            @endif
            @if($featuredProjects > 0)
                <a href="{{ route('admin.projects.index') }}" class="rounded-full bg-white border border-navy/15 px-4 py-2 text-navy shadow-sm">{{ $featuredProjects }} featured project{{ $featuredProjects === 1 ? '' : 's' }} on the homepage</a>
            @endif
        </div>
    @endif
@endif

<div class="mt-8 grid lg:grid-cols-2 gap-6">
    @if(auth()->user()->hasPermission('enquiries.manage'))
    <section class="bg-white rounded-md border border-navy/10 shadow-sm overflow-hidden">
        <header class="flex items-center justify-between px-6 py-4 border-b border-navy/10 bg-cream/60">
            <h2 class="font-extrabold text-navy">Recent Messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">View All</a>
        </header>
        <div class="divide-y divide-navy/8">
            @forelse($recentMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="flex items-start justify-between gap-4 px-6 py-4 hover:bg-cream/50 transition">
                    <span>
                        <span class="block font-bold text-navy">{{ $message->name }} <span class="font-semibold text-navy-muted">— {{ $message->subject }}</span></span>
                        <span class="block text-sm text-navy-muted truncate max-w-sm">{{ \Illuminate\Support\Str::limit($message->message, 70) }}</span>
                    </span>
                    <span class="shrink-0 text-xs font-bold text-navy-muted">{{ $message->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="px-6 py-8 text-sm font-semibold text-navy-muted">No contact messages yet.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-white rounded-md border border-navy/10 shadow-sm overflow-hidden">
        <header class="flex items-center justify-between px-6 py-4 border-b border-navy/10 bg-cream/60">
            <h2 class="font-extrabold text-navy">Recent Quote Requests</h2>
            <a href="{{ route('admin.quotes.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">View All</a>
        </header>
        <div class="divide-y divide-navy/8">
            @forelse($recentQuotes as $quote)
                <a href="{{ route('admin.quotes.show', $quote) }}" class="flex items-start justify-between gap-4 px-6 py-4 hover:bg-cream/50 transition">
                    <span>
                        <span class="block font-bold text-navy">{{ $quote->name }} <span class="font-semibold text-navy-muted">— {{ $quote->service_type }}</span></span>
                        <span class="block text-sm text-navy-muted">{{ $quote->location ?? 'Location not provided' }}</span>
                    </span>
                    <span class="status-badge shrink-0 {{ $quote->status === 'New' ? 'bg-gold text-navy' : 'bg-navy/10 text-gold-dark' }}">{{ $quote->status }}</span>
                </a>
            @empty
                <p class="px-6 py-8 text-sm font-semibold text-navy-muted">No quote requests yet.</p>
            @endforelse
        </div>
    </section>
    @endif

    @if(auth()->user()->hasPermission('projects.manage'))
    <section class="bg-white rounded-md border border-navy/10 shadow-sm overflow-hidden">
        <header class="flex items-center justify-between px-6 py-4 border-b border-navy/10 bg-cream/60">
            <h2 class="font-extrabold text-navy">Latest Projects</h2>
            <a href="{{ route('admin.projects.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">View All</a>
        </header>
        <div class="divide-y divide-navy/8">
            @forelse($recentProjects as $project)
                <a href="{{ route('admin.projects.edit', $project) }}" class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-cream/50 transition">
                    <span class="font-bold text-navy">{{ $project->title }}</span>
                    <span class="status-badge shrink-0 {{ $project->status === 'Ongoing' ? 'bg-gold text-navy' : 'bg-green-100 text-green-800' }}">{{ $project->status }}</span>
                </a>
            @empty
                <p class="px-6 py-8 text-sm font-semibold text-navy-muted">No projects yet.</p>
            @endforelse
        </div>
    </section>
    @endif

    @if(auth()->user()->hasPermission('blog.manage'))
    <section class="bg-white rounded-md border border-navy/10 shadow-sm overflow-hidden">
        <header class="flex items-center justify-between px-6 py-4 border-b border-navy/10 bg-cream/60">
            <h2 class="font-extrabold text-navy">Latest Blog Posts</h2>
            <a href="{{ route('admin.blog.index') }}" class="text-sm font-extrabold text-gold-dark hover:text-navy">View All</a>
        </header>
        <div class="divide-y divide-navy/8">
            @forelse($recentPosts as $post)
                <a href="{{ route('admin.blog.edit', $post) }}" class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-cream/50 transition">
                    <span>
                        <span class="block font-bold text-navy">{{ \Illuminate\Support\Str::limit($post->title, 50) }}</span>
                        <span class="block text-sm text-navy-muted">{{ $post->category }}</span>
                    </span>
                    <span class="status-badge shrink-0 {{ $post->is_published ? 'bg-green-100 text-green-800' : 'bg-navy/10 text-gold-dark' }}">{{ $post->is_published ? 'Published' : 'Draft' }}</span>
                </a>
            @empty
                <p class="px-6 py-8 text-sm font-semibold text-navy-muted">No blog posts yet.</p>
            @endforelse
        </div>
    </section>
    @endif
</div>
@endsection
