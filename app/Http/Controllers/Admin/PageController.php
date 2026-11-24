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
        'hero_title' => ['Hero heading, first part (H1)', false, 'e.g. Uncover The Timeless'],
        'hero_title_em' => ['Hero heading, orange italic part', false, 'e.g. Spirit Of Britain'],
        'hero_subtitle' => ['Hero sub-heading', true, null],
        'badge_1' => ['Trust badge 1', false, 'Only claim things you can prove.'],
        'badge_2' => ['Trust badge 2', false, null],
        'badge_3' => ['Trust badge 3', false, null],
        'hero_places' => ['Scrolling place names under the hero', true, 'One place per line.'],
        'journeys_eyebrow' => ['Packages: small label', false, null],
        'journeys_title' => ['Packages: heading', false, 'Edit the packages under Packages.'],
        'journeys_text' => ['Packages: intro', true, null],
        'dest_eyebrow' => ['Destinations: small label', false, null],
        'dest_title' => ['Destinations: heading', false, 'Edit destinations under Destinations.'],
        'dest_text' => ['Destinations: intro', true, null],
        'types_eyebrow' => ['Tour types: small label', false, null],
        'types_title' => ['Tour types: heading', false, null],
        'types_text' => ['Tour types: intro', true, 'Edit tour types under Tour types.'],
        'places_eyebrow' => ['Featured places: small label', false, null],
        'places_title' => ['Featured places: heading', false, 'Edit the places under Home blocks.'],
        'places_text' => ['Featured places: intro', true, null],
        'places_list_label' => ['Featured places: list label', false, null],
        'exp_eyebrow' => ['Experiences: small label', false, null],
        'exp_title' => ['Experiences: heading', false, 'Edit the cards under Home blocks.'],
        'exp_text' => ['Experiences: intro', true, null],
        'why_eyebrow' => ['"Why us": small label', false, null],
        'why_title' => ['"Why us": heading', false, null],
        'why_text' => ['"Why us": intro', true, null],
        'why_items' => ['"Why us" cards', true, 'One per line: Title | Description | icon (users, map, diamond, headset, compass) | Stat | Stat label. Only use stats you can back up.'],
        'how_eyebrow' => ['"How it works": small label', false, null],
        'how_title' => ['"How it works": heading', false, null],
        'how_text' => ['"How it works": intro', true, null],
        'how_items' => ['"How it works" steps', true, 'One per line: Title | Description'],
        'gallery_eyebrow' => ['Gallery: small label', false, null],
        'gallery_title' => ['Gallery: heading', false, 'Edit the pictures under Home blocks.'],
        'gallery_text' => ['Gallery: intro', true, null],
        'story_eyebrow' => ['Our story: small label', false, null],
        'story_title' => ['Our story: heading', false, 'Edit the numbers under Home blocks.'],
        'story_text' => ['Our story: text', true, null],
        'partners_eyebrow' => ['Partners: small label', false, null],
        'partners_title' => ['Partners: heading', false, 'Edit the logos under Home blocks.'],
        'partners_text' => ['Partners: text', true, null],
        'faq_eyebrow' => ['FAQ: small label', false, null],
        'faq_title' => ['FAQ: heading', false, 'Edit questions under FAQs.'],
        'cta_title' => ['Final call to action heading', false, 'Shown on every page.'],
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
