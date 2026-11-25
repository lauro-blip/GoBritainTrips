<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImageStore;
use App\Support\Html;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Generic admin CRUD driven by a field list. Subclasses define model() and config().
 *
 * config(): label, plural, route (route name prefix, e.g. admin.packages), columns [field => heading],
 *           fields [ [name,label,type,rules,options,help,half] ], reorder (bool), duplicate (bool), slugFrom
 * field types: text number textarea rich select checkbox lines image datetime
 */
abstract class CrudController extends Controller
{
    abstract protected function model(): string;

    abstract protected function config(): array;

    protected function query()
    {
        return $this->model()::query();
    }

    /** Extra data passed to the form view (e.g. select options). */
    protected function formData(?Model $item): array
    {
        return [];
    }

    public function index(Request $request)
    {
        $c = $this->config();
        $q = $this->query();
        if ($c['reorder'] ?? false) {
            $q->orderBy('sort_order');
        } else {
            $q->latest('id');
        }

        return view('admin.crud.index', ['c' => $c, 'items' => $q->get()]);
    }

    public function create()
    {
        return view('admin.crud.form', ['c' => $this->config(), 'item' => new ($this->model())] + $this->formData(null));
    }

    public function store(Request $request)
    {
        $item = new ($this->model());
        $this->persist($request, $item);

        return redirect()->route($this->config()['route'].'.edit', $item)->with('status', $this->config()['label'].' created.');
    }

    public function edit(int $id)
    {
        $item = $this->model()::findOrFail($id);

        return view('admin.crud.form', ['c' => $this->config(), 'item' => $item] + $this->formData($item));
    }

    public function update(Request $request, int $id)
    {
        $item = $this->model()::findOrFail($id);
        $this->persist($request, $item);

        return back()->with('status', $this->config()['label'].' saved.');
    }

    public function destroy(int $id)
    {
        $item = $this->model()::findOrFail($id);
        $this->beforeDelete($item);
        $item->delete();

        return redirect()->route($this->config()['route'].'.index')->with('status', $this->config()['label'].' deleted.');
    }

    public function duplicate(int $id)
    {
        $item = $this->model()::findOrFail($id);
        $copy = $item->replicate();
        $slugField = $this->slugField();
        if ($slugField) {
            $copy->{$slugField} = $this->uniqueSlug($item->{$slugField}.'-copy', null);
        }
        foreach (['title', 'name'] as $f) {
            if (isset($copy->{$f})) {
                $copy->{$f} = $copy->{$f}.' (copy)';
            }
        }
        if (isset($copy->is_published)) {
            $copy->is_published = false;
        }
        $copy->save();
        $this->afterDuplicate($item, $copy);

        return redirect()->route($this->config()['route'].'.edit', $copy)->with('status', 'Duplicated. Review and publish when ready.');
    }

    /** Swap sort_order with the neighbour (dir = up|down). */
    public function move(Request $request, int $id)
    {
        $items = $this->query()->orderBy('sort_order')->orderBy('id')->get()->values();
        $i = $items->search(fn ($m) => $m->id === $id);
        $j = $request->query('dir') === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($items[$j])) {
            $items->splice($i, 1, [$items[$j]]);   // swap
            $items->splice($j, 1, [$this->model()::find($id)]);
        }
        foreach ($items as $n => $m) {
            $this->model()::whereKey($m->id)->update(['sort_order' => $n]);
        }

        return back();
    }

    protected function beforeDelete(Model $item): void
    {
        foreach ($this->config()['fields'] as $f) {
            if ($f['type'] === 'image') {
                $this->deleteImageIfUnused($item, $f['name']);
            }
        }
    }

    /** Duplicated records share image files, so only remove a file nothing else points at. */
    private function deleteImageIfUnused(Model $item, string $field): void
    {
        $path = $item->{$field};
        if ($path && $this->model()::where($field, $path)->where('id', '!=', $item->id)->doesntExist()) {
            app(ImageStore::class)->delete($path);
        }
    }

    protected function afterDuplicate(Model $original, Model $copy): void
    {
    }

    protected function afterSave(Model $item): void
    {
    }

    protected function slugField(): ?string
    {
        return collect($this->config()['fields'])->firstWhere('name', 'slug') ? 'slug' : null;
    }

    private function uniqueSlug(string $base, ?int $ignoreId): string
    {
        $slug = Str::slug($base) ?: 'item';
        $candidate = $slug;
        $n = 2;
        while ($this->model()::where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $slug.'-'.$n++;
        }

        return $candidate;
    }

    private function persist(Request $request, Model $item): void
    {
        $fields = $this->config()['fields'];
        $table = $item->getTable();
        $rules = [];

        foreach ($fields as $f) {
            $name = $f['name'];
            $r = $f['rules'] ?? ['nullable'];
            if ($f['type'] === 'image') {
                $r = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'];
            }
            if ($f['type'] === 'checkbox') {
                $r = ['boolean'];
            }
            if (! empty($f['unique'])) {
                $r[] = Rule::unique($table, $name)->ignore($item->id);
            } elseif ($name === 'slug') {
                $r = ['nullable', 'alpha_dash', 'max:150', Rule::unique($table, 'slug')->ignore($item->id)];
            }
            $rules[$name] = $r;
        }

        $request->validate($rules);
        $data = [];

        foreach ($fields as $f) {
            $name = $f['name'];
            $type = $f['type'];
            $value = $request->input($name);
            if (! empty($f['virtual'])) {
                continue;   // saved by afterSave()
            }

            switch ($type) {
                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'image':
                    if ($request->hasFile($name)) {
                        $this->deleteImageIfUnused($item, $name);
                        $data[$name] = app(ImageStore::class)->save($request->file($name), $f['ratio'] ?? null)['path'];
                    } elseif ($request->boolean($name.'_remove')) {
                        $this->deleteImageIfUnused($item, $name);
                        $data[$name] = null;
                    }
                    break;
                case 'rich':
                    $data[$name] = Html::clean($value);
                    break;
                case 'json':
                    $decoded = trim((string) $value) === '' ? null : json_decode((string) $value, true);
                    if (trim((string) $value) !== '' && ! is_array($decoded)) {
                        throw ValidationException::withMessages([$name => 'This field must be valid JSON (or empty).']);
                    }
                    $data[$name] = $decoded;
                    break;
                case 'lines':
                    $data[$name] = $this->parseLines((string) $value, $f['pairs'] ?? null);
                    break;
                case 'number':
                    $data[$name] = ($value === null || $value === '') ? ($f['default'] ?? null) : $value;
                    break;
                default:
                    $data[$name] = is_string($value) ? trim(strip_tags($value)) : $value;
                    $data[$name] = $data[$name] === '' ? null : $data[$name];
            }
        }

        // Alt text is required for every image that ends up set.
        foreach ($fields as $f) {
            if ($f['type'] === 'image' && ! empty($f['alt'])) {
                $hasImage = array_key_exists($f['name'], $data) ? $data[$f['name']] : $item->{$f['name']};
                if ($hasImage && blank($data[$f['alt']] ?? $item->{$f['alt']})) {
                    throw ValidationException::withMessages([$f['alt'] => 'Alt text is required for images (it describes the picture for accessibility and SEO).']);
                }
            }
        }

        if ($slugField = $this->slugField()) {
            $from = $this->config()['slugFrom'] ?? 'title';
            $data[$slugField] = $this->uniqueSlug($data[$slugField] ?: ($data[$from] ?? 'item'), $item->id);
        }

        $item->fill($data)->save();
        $this->afterSave($item);
    }

    /** "one per line" -> array, or "Title | Body" per line -> [[key1 => , key2 => ]] */
    private function parseLines(string $text, ?array $pairKeys): ?array
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', strip_tags($text))), fn ($l) => $l !== ''));
        if (! $lines) {
            return null;
        }
        if (! $pairKeys) {
            return $lines;
        }

        return array_map(function ($line) use ($pairKeys) {
            $parts = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

            return [$pairKeys[0] => $parts[0], $pairKeys[1] => $parts[1]];
        }, $lines);
    }
}
