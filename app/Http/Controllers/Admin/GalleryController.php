<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Http\Traits\HandlesImageUploads;
use App\Models\Category;
use App\Models\GalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.gallery.index', [
            'images' => GalleryImage::orderBy('sort_order')->paginate(18),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', [
            'galleryImage' => new GalleryImage,
            'categories' => Category::namesForType('gallery'),
        ]);
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $this->resolveUploadedImage($request, $request->validated(), 'image_upload', 'gallery');
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        GalleryImage::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image added successfully.');
    }

    public function edit(GalleryImage $gallery): View
    {
        return view('admin.gallery.form', [
            'galleryImage' => $gallery,
            'categories' => Category::namesForType('gallery'),
        ]);
    }

    public function update(GalleryRequest $request, GalleryImage $gallery): RedirectResponse
    {
        $data = $this->resolveUploadedImage($request, $request->validated(), 'image_upload', 'gallery', $gallery->image);
        $data['is_active'] = $request->boolean('is_active');

        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated successfully.');
    }

    public function destroy(GalleryImage $gallery): RedirectResponse
    {
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image deleted.');
    }
}
