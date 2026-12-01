@extends('layouts.admin')
@section('title', 'Quiz')

@section('content')
<h1 class="!text-3xl">Hero quiz</h1>
<p class="mt-2 max-w-3xl text-sm">One question per step. Tile questions move on automatically when clicked; dropdown questions move on as soon as an option is picked (keyboard: arrows, then Enter). Changes appear on the site straight away. After adding or removing steps, re-run <code>php artisan ghl:setup</code> so GoHighLevel has a field for each step.</p>

<div class="card mt-6 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-surface-alt"><tr><th class="px-4 py-3">#</th><th>Question</th><th>Type</th><th>Options</th><th>Active</th><th class="pr-4 text-right">Actions</th></tr></thead>
        <tbody>
        @foreach($steps as $i => $s)
            <tr class="border-t border-brand/10">
                <td class="px-4 py-3">{{ $i + 1 }}</td>
                <td><a class="link" href="{{ route('admin.quiz.edit', $s) }}">{{ $s->question }}</a><br><span class="text-xs">key: {{ $s->key }}</span></td>
                <td>{{ $s->type === 'tiles' ? 'Tiles' : 'Dropdown' }}</td><td>{{ $s->options_count }}</td>
                <td><form method="POST" action="{{ route('admin.quiz.steps.toggle', $s) }}">@csrf<button class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $s->is_active ? 'bg-success/10 text-success' : 'bg-surface-alt' }}">{{ $s->is_active ? 'Active' : 'Off' }}</button></form></td>
                <td class="py-3 pr-4"><div class="flex justify-end gap-2">
                    <form method="POST" action="{{ route('admin.quiz.steps.move', [$s, 'dir' => 'up']) }}">@csrf<button class="rounded border border-brand/20 px-2 py-1" aria-label="Move up">&uarr;</button></form>
                    <form method="POST" action="{{ route('admin.quiz.steps.move', [$s, 'dir' => 'down']) }}">@csrf<button class="rounded border border-brand/20 px-2 py-1" aria-label="Move down">&darr;</button></form>
                    <a class="btn btn-outline !min-h-9 !px-3 !py-1" href="{{ route('admin.quiz.edit', $s) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.quiz.steps.destroy', $s) }}" data-confirm="Delete this step and its options?">@csrf @method('DELETE')<button class="btn !min-h-9 !px-3 !py-1 border border-danger text-danger hover:bg-danger hover:text-white">Delete</button></form></div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<form method="POST" action="{{ route('admin.quiz.steps.store') }}" class="card mt-6 grid gap-4 p-5 sm:grid-cols-[1fr_12rem_auto] sm:items-end">@csrf
    <div><label for="question" class="field-label">New question</label><input id="question" name="question" required maxlength="200" class="field-input"></div>
    <div><label for="type" class="field-label">Answer style</label><select id="type" name="type" class="field-input"><option value="tiles">Tiles</option><option value="select">Dropdown</option></select></div>
    <button class="btn btn-dark">Add step</button>
</form>
@endsection
