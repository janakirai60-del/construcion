<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::orderBy('type')->orderBy('sort_order')->orderBy('name')->paginate(20),
            'types' => Category::TYPES,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category, 'types' => Category::TYPES]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        Category::create($data);
        Category::invalidateCache();

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category, 'types' => Category::TYPES]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());
        Category::invalidateCache();

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        Category::invalidateCache();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted. Existing content keeps its category name.');
    }
}
