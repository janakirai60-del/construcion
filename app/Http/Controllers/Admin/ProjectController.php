<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Http\Traits\HandlesImageUploads;
use App\Models\Category;
use App\Models\Project;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use HandlesImageUploads;

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'category' => $request->query('category'),
            'status' => $request->query('status'),
            'published' => $request->query('published'),
        ];

        $projects = Project::with('creator')
            ->when($filters['q'] !== '', fn ($query) => $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%'.$filters['q'].'%')
                    ->orWhere('location', 'like', '%'.$filters['q'].'%')
                    ->orWhere('client', 'like', '%'.$filters['q'].'%');
            }))
            ->when($filters['category'], fn ($query) => $query->where('category', $filters['category']))
            ->when($filters['status'], fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['published'] !== null && $filters['published'] !== '', fn ($query) => $query->where('is_published', $filters['published'] === '1'))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'filters' => $filters,
            'categories' => $this->categoryNames(new Project),
            'statuses' => Project::STATUSES,
            'publishedCount' => Project::where('is_published', true)->count(),
            'draftCount' => Project::where('is_published', false)->count(),
        ]);
    }

    public function create(): View
    {
        $project = new Project;

        return view('admin.projects.form', compact('project') + ['categories' => $this->categoryNames($project)]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);
        $data['created_by'] = $request->user()->id;

        $project = Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', $project->is_published ? 'Project published successfully.' : 'Project saved as draft.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project') + ['categories' => $this->categoryNames($project)]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($this->prepareData($request, $project));

        return redirect()->route('admin.projects.index')
            ->with('success', $project->is_published ? 'Project updated and published.' : 'Project updated and saved as draft.');
    }

    public function togglePublish(Project $project): RedirectResponse
    {
        $project->is_published = ! $project->is_published;

        if ($project->is_published && empty($project->published_at)) {
            $project->published_at = now();
        }

        $project->save();

        return redirect()->route('admin.projects.index')
            ->with('success', $project->is_published ? '“'.$project->title.'” is now published.' : '“'.$project->title.'” moved to drafts.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $service = app(ImageUploadService::class);

        foreach (collect([$project->image])->merge($project->gallery ?? []) as $path) {
            if ($service->isLocalPath($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function prepareData(ProjectRequest $request, ?Project $project = null): array
    {
        $data = $this->resolveUploadedImage($request, $request->validated(), 'image_upload', 'projects', $project?->image);
        $data['is_published'] = $request->has('is_published')
            ? $request->boolean('is_published')
            : ($project?->is_published ?? false);
        $data['is_featured'] = $request->boolean('is_featured') && $data['is_published'];
        $data['sort_order'] = $data['sort_order'] ?? $project?->sort_order ?? 0;

        if ($data['is_published'] && empty($data['published_at'] ?? null)) {
            $data['published_at'] = $project?->published_at ?? now();
        }

        if (empty($data['year'] ?? null)) {
            $date = $data['completion_date'] ?? $data['start_date'] ?? null;
            $data['year'] = $date ? (int) substr((string) $date, 0, 4) : ($project?->year ?? null);
        }

        $data['gallery'] = $this->resolveGallery($request, $project);

        unset($data['gallery_existing'], $data['gallery_remove'], $data['gallery_uploads'], $data['gallery_text']);

        $data = array_filter($data, fn ($key) => ! str_starts_with((string) $key, 'gallery_upload'), ARRAY_FILTER_USE_KEY);

        return $data;
    }

    private function resolveGallery(ProjectRequest $request, ?Project $project): array
    {
        $validated = $request->validated();

        $existing = $validated['gallery_existing'] ?? ($project?->gallery ?? []);
        $remove = $validated['gallery_remove'] ?? [];
        $kept = array_values(array_diff($existing, $remove));
        $urls = $validated['gallery'] ?? [];

        $uploads = [];
        foreach ($request->file('gallery_uploads', []) as $file) {
            $uploads[] = app(ImageUploadService::class)->store($file, 'projects/gallery');
        }

        return array_values(array_unique([...$kept, ...$urls, ...$uploads]));
    }

    private function categoryNames(Project $project): array
    {
        $names = Category::namesForType('project');

        if ($project->category && ! in_array($project->category, $names, true)) {
            $names[] = $project->category;
        }

        return $names;
    }
}
