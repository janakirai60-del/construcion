<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        $stats = [];

        if ($user->hasPermission('projects.manage')) {
            $stats[] = ['label' => 'Projects', 'value' => Project::count(), 'url' => route('admin.projects.index')];
            $stats[] = ['label' => 'Services', 'value' => Service::count(), 'url' => route('admin.services.index')];
        }

        if ($user->hasPermission('blog.manage')) {
            $stats[] = ['label' => 'Published Posts', 'value' => BlogPost::where('is_published', true)->count(), 'url' => route('admin.blog.index')];
        }

        if ($user->hasPermission('enquiries.manage')) {
            $stats[] = ['label' => 'Unread Messages', 'value' => ContactMessage::unread()->count(), 'url' => route('admin.messages.index')];
            $stats[] = ['label' => 'New Quote Requests', 'value' => QuoteRequest::where('status', 'New')->count(), 'url' => route('admin.quotes.index')];
            $stats[] = ['label' => 'Enquiries (30 days)', 'value' => $this->enquiriesSince(now()->subDays(30)), 'url' => route('admin.quotes.index')];
        }

        if ($user->hasPermission('gallery.manage')) {
            $stats[] = ['label' => 'Gallery Images', 'value' => GalleryImage::count(), 'url' => route('admin.gallery.index')];
        }
        if ($user->hasPermission('team.manage')) {
            $stats[] = ['label' => 'Team Members', 'value' => TeamMember::count(), 'url' => route('admin.team.index')];
        }
        if ($user->hasPermission('testimonials.manage')) {
            $stats[] = ['label' => 'Testimonials', 'value' => Testimonial::count(), 'url' => route('admin.testimonials.index')];
        }

        $chart = ['labels' => [], 'values' => []];
        if ($user->hasPermission('enquiries.manage')) {
            for ($i = 5; $i >= 0; $i--) {
                $start = now()->subMonths($i)->startOfMonth();
                $end = $start->copy()->endOfMonth();
                $chart['labels'][] = $start->format('M');
                $chart['values'][] = ContactMessage::whereBetween('created_at', [$start, $end])->count()
                    + QuoteRequest::whereBetween('created_at', [$start, $end])->count();
            }
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'chartMax' => max(array_merge([1], $chart['values'])),
            'recentMessages' => $user->hasPermission('enquiries.manage') ? ContactMessage::latest()->take(5)->get() : collect(),
            'recentQuotes' => $user->hasPermission('enquiries.manage') ? QuoteRequest::latest()->take(5)->get() : collect(),
            'recentProjects' => $user->hasPermission('projects.manage') ? Project::latest()->take(5)->get() : collect(),
            'recentPosts' => $user->hasPermission('blog.manage') ? BlogPost::latestFirst()->take(5)->get() : collect(),
            'draftPosts' => $user->hasPermission('blog.manage') ? BlogPost::where('is_published', false)->count() : 0,
            'featuredProjects' => $user->hasPermission('projects.manage') ? Project::where('is_featured', true)->count() : 0,
        ]);
    }

    private function enquiriesSince(Carbon $since): int
    {
        return ContactMessage::where('created_at', '>=', $since)->count()
            + QuoteRequest::where('created_at', '>=', $since)->count();
    }
}
