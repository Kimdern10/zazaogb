<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Support\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = in_array($request->integer('per_page'), [12, 24, 48, 96], true) ? $request->integer('per_page') : 24;

        return view('admin.gallery.index', [
            'images' => GalleryImage::query()->orderBy('sort_order')->orderByDesc('id')->paginate($perPage)->withQueryString(),
        ]);
    }

    /**
     * Upload one or more photos at once.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'max:30'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'caption' => ['nullable', 'string', 'max:200'],
        ], [
            'photos.required' => 'Choose at least one photo.',
            'photos.*.max' => 'Each photo must be 8 MB or smaller.',
            'photos.*.image' => 'Only JPG, PNG or WebP photos can be uploaded.',
        ]);

        File::ensureDirectoryExists(public_path('uploads/gallery'));
        $order = (int) GalleryImage::max('sort_order');

        foreach ($request->file('photos') as $file) {
            GalleryImage::create([
                'image' => ImageOptimizer::store($file, 'uploads/gallery', Str::random(10).'-'.time()),
                'caption' => $request->input('caption'),
                'sort_order' => ++$order,
            ]);
        }

        $count = count($request->file('photos'));

        return back()->with('status', $count === 1 ? 'Photo added to the gallery.' : "{$count} photos added to the gallery.");
    }

    public function update(Request $request, GalleryImage $image): RedirectResponse
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        $image->update(['caption' => $data['caption'] ?? null, 'sort_order' => (int) ($data['sort_order'] ?? 0)]);

        return back()->with('status', 'Photo updated.');
    }

    public function destroy(GalleryImage $image): RedirectResponse
    {
        $image->delete();

        return back()->with('status', 'Photo moved to the Trash.');
    }
}
