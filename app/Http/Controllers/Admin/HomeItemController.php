<?php

namespace App\Http\Controllers\Admin;

use App\Models\HomeItem;
use Illuminate\Http\Request;

/** Repeating blocks on the home page: featured places, experiences, gallery, story stats, partner logos. */
class HomeItemController extends CrudController
{
    protected function model(): string
    {
        return HomeItem::class;
    }

    protected function query()
    {
        return HomeItem::query()->orderBy('group');
    }

    protected function config(): array
    {
        return [
            'label' => 'Home block', 'plural' => 'Home page blocks', 'route' => 'admin.home-items', 'reorder' => true,
            'columns' => ['group' => 'Section', 'title' => 'Title', 'is_active' => 'Active'],
            'help' => 'The repeating blocks on the home page. Pick the section, then fill in the fields that section uses: Featured places (title, grid reference in Value, details, two images), Experiences (title, description, details like "Journey | 25", image), Gallery (title + image), Story stats (title, description, number in Value), Partner logos (title + logo image).',
            'fields' => [
                ['name' => 'group', 'label' => 'Section', 'type' => 'select', 'options' => HomeItem::GROUPS, 'rules' => ['required', 'in:'.implode(',', array_keys(HomeItem::GROUPS))], 'half' => true],
                ['name' => 'is_active', 'label' => 'Active (shown on the site)', 'type' => 'checkbox', 'half' => true],
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'max:150'], 'half' => true],
                ['name' => 'value', 'label' => 'Value (grid reference or stat number, e.g. TQ 30 80 or 214+. Gallery: keywords, comma separated, that pick the packages listed on hover, e.g. castle, snowdon)', 'type' => 'text', 'rules' => ['nullable', 'max:60'], 'half' => true],
                ['name' => 'subtitle', 'label' => 'Description / second line', 'type' => 'textarea', 'rows' => 2, 'rules' => ['nullable', 'max:500']],
                ['name' => 'meta', 'label' => 'Details (one per line: Label | Value)', 'type' => 'lines', 'pairs' => ['label', 'value'], 'rows' => 5],
                ['name' => 'image', 'label' => 'Main image', 'type' => 'image', 'alt' => 'image_alt'],
                ['name' => 'image_alt', 'label' => 'Image alt text (required when there is an image)', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
                ['name' => 'extra_image', 'label' => 'Second image (featured places: the highlighted map)', 'type' => 'image'],
                ['name' => 'url', 'label' => 'Link (optional)', 'type' => 'text', 'rules' => ['nullable', 'max:255']],
            ],
        ];
    }

    /** Reorder only within the same section. */
    public function move(Request $request, int $id)
    {
        $item = HomeItem::findOrFail($id);
        $ids = HomeItem::where('group', $item->group)->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);
        $j = $request->query('dir') === 'up' ? $i - 1 : $i + 1;
        if (isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
        }
        foreach ($ids as $n => $rid) {
            HomeItem::whereKey($rid)->update(['sort_order' => $n]);
        }

        return back();
    }
}
