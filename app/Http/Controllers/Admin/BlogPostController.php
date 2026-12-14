<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostRequest;
use App\Http\Traits\HandlesImageUploads;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.blog.index', [
            'posts' => BlogPost::with('authorUser')->latestFirst()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.form', [
            'post' => new BlogPost,
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(BlogPostRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);
        BlogPost::create($data);

        return redirect()->route('admin.blog.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $post): View
    {
        return view('admin.blog.form', [
            'post' => $post,
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(BlogPostRequest $request, BlogPost $post): RedirectResponse
    {
        $post->update($this->prepareData($request, $post));

        return redirect()->route('admin.blog.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Blog post deleted.');
    }

    private function prepareData(BlogPostRequest $request, ?BlogPost $post = null): array
    {
        $data = $this->resolveUploadedImage($request, $request->validated(), 'image_upload', 'blog', $post?->image);
        $data['is_published'] = $request->boolean('is_published');
        $data['user_id'] = $data['user_id'] ?? ($post?->user_id ?? $request->user()->id);

        if (empty($data['author'] ?? null) && $data['user_id']) {
            $data['author'] = User::find($data['user_id'])?->name;
        }

        if (($data['is_published'] ?? false) && empty($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
