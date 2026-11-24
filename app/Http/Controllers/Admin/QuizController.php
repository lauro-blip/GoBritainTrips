<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Quiz editor: steps and their options (add, edit, remove, reorder, toggle, icon). */
class QuizController extends Controller
{
    public const ICONS = ['england', 'wales', 'both', 'spring', 'summer', 'autumn', 'winter', 'coach', 'car', 'chauffeur', 'help', 'check', 'cross', 'wallet', 'search', 'users', 'calendar', 'map'];

    public function index()
    {
        return view('admin.quiz.index', ['steps' => QuizStep::withCount('options')->orderBy('sort_order')->get()]);
    }

    public function storeStep(Request $request)
    {
        $data = $request->validate(['question' => ['required', 'max:200'], 'type' => ['required', 'in:tiles,select']]);
        $key = Str::slug($data['question'], '_');
        $key = Str::limit($key, 30, '');
        $base = $key ?: 'step';
        for ($n = 2; QuizStep::where('key', $key)->exists(); $n++) {
            $key = $base.'_'.$n;
        }
        $step = QuizStep::create($data + ['key' => $key, 'sort_order' => (QuizStep::max('sort_order') ?? -1) + 1]);

        return redirect()->route('admin.quiz.edit', $step)->with('status', 'Step added. Now add its answer options.');
    }

    public function edit(QuizStep $step)
    {
        return view('admin.quiz.edit', ['step' => $step->load('options'), 'icons' => self::ICONS]);
    }

    public function updateStep(Request $request, QuizStep $step)
    {
        $data = $request->validate(['question' => ['required', 'max:200'], 'type' => ['required', 'in:tiles,select']]);
        $step->update($data + ['is_active' => $request->boolean('is_active')]);

        return back()->with('status', 'Step saved.');
    }

    public function toggleStep(QuizStep $step)
    {
        $step->update(['is_active' => ! $step->is_active]);

        return back();
    }

    public function moveStep(Request $request, QuizStep $step)
    {
        $this->swap(QuizStep::query(), $step->id, $request->query('dir'));

        return back();
    }

    public function destroyStep(QuizStep $step)
    {
        $step->delete();

        return redirect()->route('admin.quiz.index')->with('status', 'Step deleted.');
    }

    public function storeOption(Request $request, QuizStep $step)
    {
        $data = $this->optionData($request);
        $step->options()->create($data + ['sort_order' => ($step->options()->max('sort_order') ?? -1) + 1]);

        return back()->with('status', 'Option added.');
    }

    public function updateOption(Request $request, QuizOption $option)
    {
        $option->update($this->optionData($request) + ['is_active' => $request->boolean('is_active')]);

        return back()->with('status', 'Option saved.');
    }

    public function moveOption(Request $request, QuizOption $option)
    {
        $this->swap(QuizOption::where('quiz_step_id', $option->quiz_step_id), $option->id, $request->query('dir'));

        return back();
    }

    public function destroyOption(QuizOption $option)
    {
        $option->delete();

        return back()->with('status', 'Option deleted.');
    }

    private function optionData(Request $request): array
    {
        $d = $request->validate([
            'label' => ['required', 'max:120'], 'value' => ['nullable', 'max:100'],
            'icon' => ['nullable', 'in:'.implode(',', self::ICONS)],
        ]);

        return ['label' => strip_tags($d['label']), 'value' => strip_tags($d['value'] ?: Str::slug($d['label'], '_')), 'icon' => $d['icon'] ?? null];
    }

    private function swap($query, int $id, ?string $dir): void
    {
        $ids = $query->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $i = array_search($id, $ids, true);
        $j = $dir === 'up' ? $i - 1 : $i + 1;
        if (isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
        }
        $model = $query->getModel()::class;
        foreach ($ids as $n => $rid) {
            $model::whereKey($rid)->update(['sort_order' => $n]);
        }
    }
}
