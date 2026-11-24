<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\Html;
use Illuminate\Http\Request;

/** Home section text, About, Contact, Terms and Privacy. */
class PageController extends Controller
{
    /** Editable home-page text blocks: key => [label, multiline?, help] */
    public const HOME_FIELDS = [
        'hero_title' => ['Hero heading (H1)', false, null],
        'hero_subtitle' => ['Hero sub-heading', true, null],
        'badge_1' => ['Trust badge 1', false, 'Only claim things you can prove.'],
        'badge_2' => ['Trust badge 2', false, null],
        'badge_3' => ['Trust badge 3', false, null],
        'why_title' => ['"Why us" heading', false, null],
        'why_items' => ['"Why us" items', true, 'One per line: Title | Description'],
        'types_title' => ['Tour types heading', false, null],
        'packages_title' => ['Featured packages heading', false, null],
        'how_title' => ['"How it works" heading', false, null],
        'how_items' => ['"How it works" steps', true, 'One per line: Title | Description'],
        'testimonials_title' => ['Testimonials heading', false, 'Edit the reviews under Testimonials.'],
        'faq_title' => ['FAQ heading', false, 'Edit questions under FAQs.'],
        'cta_title' => ['Final call to action heading', false, null],
        'cta_text' => ['Final call to action text', true, null],
    ];

    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('id')->get()]);
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', ['page' => $page, 'homeFields' => self::HOME_FIELDS]);
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'seo_title' => ['nullable', 'max:70'], 'meta_description' => ['nullable', 'max:320'],
            'body' => ['nullable'], 'content' => ['nullable', 'array'], 'content.*' => ['nullable', 'string', 'max:3000'],
        ]);

        $page->fill([
            'seo_title' => $data['seo_title'] ?? null,
            'meta_description' => $data['meta_description'] ?? null,
            'noindex' => $request->boolean('noindex'),
        ]);
        if ($page->key === 'home') {
            $page->content = collect($data['content'] ?? [])->map(fn ($v) => strip_tags((string) $v))->all();
        } else {
            $page->body = Html::clean($data['body'] ?? null);
        }
        $page->save();

        return back()->with('status', 'Page saved.');
    }
}
