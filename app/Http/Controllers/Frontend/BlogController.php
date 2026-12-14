<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $publishedCategories = BlogPost::published()
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();
        $categories = array_values(array_unique([...Category::namesForType('blog'), ...$publishedCategories]));
        sort($categories);
        $category = $request->query('category');

        $posts = BlogPost::published()
            ->latestFirst()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->paginate(6)
            ->withQueryString();

        return view('pages.blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function show(BlogPost $post): View
    {
        abort_unless($post->is_published, 404);

        return view('pages.blog.show', [
            'post' => $post,
            'relatedPosts' => BlogPost::published()
                ->latestFirst()
                ->where('category', $post->category)
                ->whereKeyNot($post->id)
                ->take(3)
                ->get(),
        ]);
    }
}
