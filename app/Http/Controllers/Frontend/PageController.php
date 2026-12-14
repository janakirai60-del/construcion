<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GalleryImage;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', [
            'team' => TeamMember::active()->get(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services.index', [
            'services' => Service::active()->get(),
        ]);
    }

    public function serviceShow(Service $service): View
    {
        abort_unless($service->is_active, 404);

        return view('pages.services.show', [
            'service' => $service,
            'otherServices' => Service::active()->whereKeyNot($service->id)->take(3)->get(),
        ]);
    }

    public function projects(Request $request): View
    {
        $categories = Category::namesForType('project');
        $publishedCategories = Project::published()->distinct()->orderBy('category')->pluck('category')->all();
        $categories = array_values(array_unique([...$categories, ...$publishedCategories]));
        sort($categories);
        $category = $request->query('category');
        $status = $request->query('status');

        $projects = Project::published()
            ->ordered()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($status && in_array($status, Project::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->paginate(6)
            ->withQueryString();

        return view('pages.projects.index', [
            'projects' => $projects,
            'categories' => $categories,
            'statuses' => Project::STATUSES,
            'activeCategory' => $category,
            'activeStatus' => $status,
        ]);
    }

    public function projectShow(Project $project): View
    {
        abort_unless($project->is_published, 404);

        return view('pages.projects.show', [
            'project' => $project,
            'relatedProjects' => Project::published()
                ->ordered()
                ->where('category', $project->category)
                ->whereKeyNot($project->id)
                ->take(3)
                ->get(),
        ]);
    }

    public function gallery(): View
    {
        $images = GalleryImage::active()->get();

        return view('pages.gallery', [
            'images' => $images,
            'categories' => array_values(array_unique([
                ...Category::namesForType('gallery'),
                ...$images->pluck('category')->all(),
            ])),
        ]);
    }

    public function team(): View
    {
        return view('pages.team', [
            'team' => TeamMember::active()->get(),
        ]);
    }
}
