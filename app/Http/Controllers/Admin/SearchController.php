<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));

        $results = [
            'projects' => collect(),
            'posts' => collect(),
            'services' => collect(),
            'messages' => collect(),
            'quotes' => collect(),
        ];

        if (mb_strlen($query) >= 2) {
            $like = '%'.$query.'%';
            $user = $request->user();

            if ($user->hasPermission('projects.manage')) {
                $results['projects'] = Project::where('title', 'like', $like)->orWhere('category', 'like', $like)->take(5)->get();
            }
            if ($user->hasPermission('blog.manage')) {
                $results['posts'] = BlogPost::where('title', 'like', $like)->orWhere('excerpt', 'like', $like)->take(5)->get();
            }
            if ($user->hasPermission('services.manage')) {
                $results['services'] = Service::where('name', 'like', $like)->take(5)->get();
            }
            if ($user->hasPermission('enquiries.manage')) {
                $results['messages'] = ContactMessage::where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->take(5)->get();
                $results['quotes'] = QuoteRequest::where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('service_type', 'like', $like)
                    ->take(5)->get();
            }
        }

        return view('admin.search', [
            'query' => $query,
            'results' => $results,
            'total' => collect($results)->sum(fn ($group) => $group->count()),
        ]);
    }
}
