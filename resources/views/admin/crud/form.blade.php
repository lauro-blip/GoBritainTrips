@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Add ').strtolower($c['label']))

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-3xl">{{ $item->exists ? 'Edit' : 'Add' }} {{ strtolower($c['label']) }}</h1>
    <a href="{{ route($c['route'].'.index') }}" class="link text-sm">&larr; Back to {{ strtolower($c['plural']) }}</a>
</div>

<form method="POST" enctype="multipart/form-data" class="card mt-6 grid gap-5 p-5 sm:grid-cols-2 sm:p-8"
      action="{{ $item->exists ? route($c['route'].'.update', $item) : route($c['route'].'.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    @foreach($c['fields'] as $f)
        @php
            $name = $f['name'];
            $id = 'f-'.$name;
            $val = old($name, $item->{$name} ?? ($f['default'] ?? null));
            if ($f['type'] === 'lines' && is_array($val)) {
                $val = collect($val)->map(fn ($l) => is_array($l) ? implode(' | ', array_values($l)) : $l)->implode("\n");
            }
            if ($f['type'] === 'json' && is_array($val)) { $val = json_encode($val, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); }
            if ($f['type'] === 'datetime' && $val) { $val = \Illuminate\Support\Carbon::parse($val)->format('Y-m-d\TH:i'); }
            if ($f['type'] === 'checkbox' && ! $item->exists && ! old('_token')) { $val = in_array($name, ['is_active', 'is_published']) ? ($name === 'is_active') : false; }
        @endphp
        <div class="{{ ($f['half'] ?? false) ? '' : 'sm:col-span-2' }}">
            @if($f['type'] === 'checkbox')
                <label class="flex min-h-11 items-center gap-3 font-medium text-brand">
                    <input type="hidden" name="{{ $name }}" value="0">
                    <input type="checkbox" name="{{ $name }}" value="1" class="h-5 w-5 accent-brand" @checked($val)> {{ $f['label'] }}
                </label>
            @else
                <label for="{{ $id }}" class="field-label">{{ $f['label'] }}@if(in_array('required', $f['rules'] ?? [])) <span aria-hidden="true">*</span>@endif</label>
                @switch($f['type'])
                    @case('textarea')
                        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="field-input">{{ $val }}</textarea>@break
                    @case('json')
                        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 10 }}" class="field-input font-mono text-xs" spellcheck="false">{{ $val }}</textarea>@break
                    @case('lines')
                        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 5 }}" class="field-input font-mono text-sm">{{ $val }}</textarea>@break
                    @case('select')
                        <select id="{{ $id }}" name="{{ $name }}" class="field-input">
                            @if($f['blank'] ?? false)<option value="">None</option>@endif
                            @foreach($f['options'] as $k => $label)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $label }}</option>@endforeach
                        </select>@break
                    @case('rich')
                        <input id="{{ $id }}" type="hidden" name="{{ $name }}" value="{{ $val }}">
                        <trix-editor input="{{ $id }}" class="trix-content field-input min-h-48 bg-white" aria-label="{{ $f['label'] }}"></trix-editor>@break
                    @case('image')
                        @if($item->{$name})
                            <x-picture :src="$item->{$name}" alt="" class="mb-2 h-28 w-auto rounded" sizes="200px" />
                            <label class="mb-2 flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $name }}_remove" value="1" class="h-4 w-4"> Remove this image</label>
                        @endif
                        <input id="{{ $id }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="field-input !py-2">@break
                    @case('number')
                        <input id="{{ $id }}" type="number" step="any" name="{{ $name }}" value="{{ $val }}" class="field-input">@break
                    @case('datetime')
                        <input id="{{ $id }}" type="datetime-local" name="{{ $name }}" value="{{ $val }}" class="field-input">@break
                    @default
                        <input id="{{ $id }}" type="text" name="{{ $name }}" value="{{ $val }}" class="field-input">
                @endswitch
                @if(! empty($f['help']))<p class="mt-1 text-xs">{{ $f['help'] }}</p>@endif
            @endif
        </div>
    @endforeach

    <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
        <button class="btn btn-dark btn-lg">Save</button>
        @if($item->exists && $c['route'] === 'admin.packages')<a class="link" href="{{ route('packages.show', $item->slug) }}" target="_blank" rel="noopener">View on site &nearr;</a>@endif
    </div>
</form>

@isset($gallery)
    @if($item->exists)
    <section class="card mt-8 p-5 sm:p-8" aria-labelledby="gallery-h">
        <h2 id="gallery-h" class="!text-2xl">Gallery images</h2>
        <p class="mt-1 text-sm">Alt text is required: describe what the picture shows (helps accessibility and SEO).</p>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($gallery as $img)
                <div class="rounded-lg border border-brand/15 p-3">
                    <x-picture :src="$img->path" :alt="$img->alt" class="aspect-[3/2] w-full rounded object-cover" sizes="300px" />
                    <form method="POST" action="{{ route('admin.package-images.update', $img) }}" class="mt-2 flex gap-2">@csrf @method('PUT')
                        <label class="sr-only" for="alt-{{ $img->id }}">Alt text</label>
                        <input id="alt-{{ $img->id }}" name="alt" value="{{ $img->alt }}" class="field-input !min-h-9 text-sm" required>
                        <button class="btn btn-outline !min-h-9 !px-3">Save</button>
                    </form>
                    <div class="mt-2 flex gap-2">
                        <form method="POST" action="{{ route('admin.package-images.move', [$img, 'dir' => 'up']) }}">@csrf<button class="rounded border border-brand/20 px-2 py-1" aria-label="Move earlier">&larr;</button></form>
                        <form method="POST" action="{{ route('admin.package-images.move', [$img, 'dir' => 'down']) }}">@csrf<button class="rounded border border-brand/20 px-2 py-1" aria-label="Move later">&rarr;</button></form>
                        <form method="POST" action="{{ route('admin.package-images.destroy', $img) }}" data-confirm="Remove this image?" class="ml-auto">@csrf @method('DELETE')<button class="text-sm text-danger underline">Remove</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.package-images.store', $item) }}" class="mt-6 grid gap-3 sm:grid-cols-[1fr_1fr_auto] sm:items-end">@csrf
            <div><label for="new-img" class="field-label">Add image</label><input id="new-img" type="file" name="image" required accept="image/jpeg,image/png,image/webp" class="field-input !py-2"></div>
            <div><label for="new-alt" class="field-label">Alt text *</label><input id="new-alt" name="alt" required maxlength="200" class="field-input"></div>
            <button class="btn btn-dark">Upload</button>
        </form>
    </section>
    @endif
@endisset
@endsection
