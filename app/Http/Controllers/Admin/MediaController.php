<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\ImageStore;
use Illuminate\Http\Request;

/** Media library: validated upload, auto-resize, WebP with responsive sizes. */
class MediaController extends Controller
{
    public function index()
    {
        return view('admin.media', ['items' => Media::latest()->paginate(24)]);
    }

    public function store(Request $request, ImageStore $store)
    {
        $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'alt' => ['required', 'max:200'],
        ], ['alt.required' => 'Alt text is required: describe what the picture shows.']);

        $saved = $store->save($request->file('image'));
        Media::create([
            'path' => $saved['path'], 'alt' => strip_tags($request->input('alt')),
            'width' => $saved['width'], 'height' => $saved['height'],
        ]);

        return back()->with('status', 'Image uploaded and converted to WebP.');
    }

    public function destroy(Media $media, ImageStore $store)
    {
        $store->delete($media->path);
        $media->delete();

        return back()->with('status', 'Image deleted. Anywhere it was used will show a placeholder.');
    }
}
