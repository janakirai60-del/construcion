@extends('layouts.admin')

@section('title', 'Manage Testimonials')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <span class="eyebrow">Content</span>
        <h1 class="mt-3 text-3xl font-extrabold text-navy">Testimonials</h1>
        <p class="mt-1.5 text-sm text-navy-muted font-semibold">Client reviews shown on the homepage and about page.</p>
    </div>
    <a href="{{ route('admin.testimonials.create') }}" class="btn-gold !py-3">Add Testimonial</a>
</div>

<div class="mt-7 grid lg:grid-cols-2 gap-5">
    @forelse($testimonials as $testimonial)
        <article class="bg-white rounded-md border border-navy/10 shadow-sm p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="font-bold text-gold-dark">{{ str_repeat('★', $testimonial->rating) }}<span class="text-navy/20">{{ str_repeat('★', 5 - $testimonial->rating) }}</span></p>
                    <h2 class="mt-1 font-bold text-navy">{{ $testimonial->name }}</h2>
                    <p class="text-sm font-semibold text-navy-muted">{{ $testimonial->role }}</p>
                </div>
                @if($testimonial->is_active)<span class="status-badge bg-green-100 text-green-800">Active</span>@else<span class="status-badge bg-navy/10 text-gold-dark">Hidden</span>@endif
            </div>
            <p class="mt-3 text-sm font-semibold text-navy-muted leading-relaxed">{{ \Illuminate\Support\Str::limit($testimonial->content, 180) }}</p>
            <div class="mt-4 flex items-center gap-4">
                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="font-extrabold text-gold-dark hover:text-navy text-sm">Edit</a>
                <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Delete this testimonial?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="font-extrabold text-red-600 hover:text-red-800 text-sm">Delete</button>
                </form>
            </div>
        </article>
    @empty
        <p class="lg:col-span-2 text-center font-semibold text-navy-muted py-10">No testimonials yet.</p>
    @endforelse
</div>
<div class="mt-6">{{ $testimonials->links() }}</div>
@endsection
