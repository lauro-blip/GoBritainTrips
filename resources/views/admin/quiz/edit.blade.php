@extends('layouts.admin')
@section('title', 'Edit quiz step')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-3xl">Edit quiz step</h1><a class="link text-sm" href="{{ route('admin.quiz.index') }}">&larr; Back to quiz</a>
</div>

<form method="POST" action="{{ route('admin.quiz.steps.update', $step) }}" class="card mt-6 grid gap-4 p-5 sm:grid-cols-[1fr_12rem] sm:items-end">@csrf @method('PUT')
    <div><label for="question" class="field-label">Question</label><input id="question" name="question" value="{{ old('question', $step->question) }}" required class="field-input"></div>
    <div><label for="type" class="field-label">Answer style</label><select id="type" name="type" class="field-input"><option value="tiles" @selected($step->type === 'tiles')>Tiles</option><option value="select" @selected($step->type === 'select')>Dropdown</option></select></div>
    <label class="flex items-center gap-2 font-medium text-brand"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="h-5 w-5 accent-brand" @checked($step->is_active)> Active</label>
    <p class="text-xs sm:col-span-2">Key (used for CRM field names, do not change lightly): <code>{{ $step->key }}</code></p>
    <div><button class="btn btn-dark">Save step</button></div>
</form>

<h2 class="mt-10 !text-2xl">Answer options</h2>
<div class="mt-4 space-y-3">
    @foreach($step->options as $o)
        <div class="card p-3">
            <form method="POST" action="{{ route('admin.quiz.options.update', $o) }}" class="grid gap-3 sm:grid-cols-[1fr_9rem_9rem_auto_auto] sm:items-end">@csrf @method('PUT')
                <div><label class="field-label" for="l{{ $o->id }}">Label</label><input id="l{{ $o->id }}" name="label" value="{{ $o->label }}" required class="field-input"></div>
                <div><label class="field-label" for="v{{ $o->id }}">Value</label><input id="v{{ $o->id }}" name="value" value="{{ $o->value }}" class="field-input"></div>
                <div><label class="field-label" for="i{{ $o->id }}">Icon</label>
                    <select id="i{{ $o->id }}" name="icon" class="field-input"><option value="">None</option>@foreach($icons as $ic)<option @selected($o->icon === $ic)>{{ $ic }}</option>@endforeach</select></div>
                <label class="flex min-h-11 items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="h-5 w-5 accent-brand" @checked($o->is_active)> Active</label>
                <button class="btn btn-outline">Save</button>
            </form>
            <div class="mt-2 flex gap-2">
                <form method="POST" action="{{ route('admin.quiz.options.move', [$o, 'dir' => 'up']) }}">@csrf<button class="rounded border border-brand/20 px-2 py-1" aria-label="Move up">&uarr;</button></form>
                <form method="POST" action="{{ route('admin.quiz.options.move', [$o, 'dir' => 'down']) }}">@csrf<button class="rounded border border-brand/20 px-2 py-1" aria-label="Move down">&darr;</button></form>
                <form method="POST" action="{{ route('admin.quiz.options.destroy', $o) }}" data-confirm="Delete this option?" class="ml-auto">@csrf @method('DELETE')<button class="text-sm text-danger underline">Delete</button></form>
            </div>
        </div>
    @endforeach
</div>

<form method="POST" action="{{ route('admin.quiz.options.store', $step) }}" class="card mt-6 grid gap-3 p-5 sm:grid-cols-[1fr_9rem_9rem_auto] sm:items-end">@csrf
    <div><label class="field-label" for="nl">New option label</label><input id="nl" name="label" required class="field-input"></div>
    <div><label class="field-label" for="nv">Value (optional)</label><input id="nv" name="value" class="field-input"></div>
    <div><label class="field-label" for="ni">Icon</label><select id="ni" name="icon" class="field-input"><option value="">None</option>@foreach($icons as $ic)<option>{{ $ic }}</option>@endforeach</select></div>
    <button class="btn btn-dark">Add option</button>
</form>
@endsection
