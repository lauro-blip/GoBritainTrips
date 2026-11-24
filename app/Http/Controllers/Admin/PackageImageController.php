<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageImage;
use App\Services\ImageStore;
use Illuminate\Http\Request;

/** Package gallery: upload (alt text required), edit alt, reorder, delete. */
class PackageImageController extends Controller
{
    public function store(Request $request, Package $package, ImageStore $store)
    {
        $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'alt' => ['required', 'string', 'max:200'],
        ], ['alt.required' => 'Alt text is required: describe what the picture shows.']);

        $saved = $store->save($request->file('image'), 3 / 2);
        $package->images()->create([
            'path' => $saved['path'], 'alt' => strip_tags($request->input('alt')),
            'sort_order' => ($package->images()->max('sort_order') ?? -1) + 1,
        ]);

        return back()->with('status', 'Image added.');
    }

    public function update(Request $request, PackageImage $image)
    {
        $image->update(['alt' => strip_tags($request->validate(['alt' => ['required', 'max:200']])['alt'])]);

        return back()->with('status', 'Alt text saved.');
    }

    public function move(Request $request, PackageImage $image)
    {
        $items = $image->package->images()->orderBy('sort_order')->orderBy('id')->get()->values();
        $i = $items->search(fn ($m) => $m->id === $image->id);
        $j = $request->query('dir') === 'up' ? $i - 1 : $i + 1;
        if (isset($items[$j])) {
            $ids = $items->pluck('id')->all();
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
            foreach ($ids as $n => $id) {
                PackageImage::whereKey($id)->update(['sort_order' => $n]);
            }
        }

        return back();
    }

    public function destroy(PackageImage $image, ImageStore $store)
    {
        // Duplicated packages share files, so only remove the file when nothing else uses it.
        if (PackageImage::where('path', $image->path)->where('id', '!=', $image->id)->doesntExist()) {
            $store->delete($image->path);
        }
        $image->delete();

        return back()->with('status', 'Image removed.');
    }
}
