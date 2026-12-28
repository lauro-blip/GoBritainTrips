@extends('layouts.admin')
@section('title', 'Edit '.$page->title)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3"><h1 class="!text-3xl">Edit: {{ $page->title }}</h1><a class="link text-sm" href="{{ route('admin.pages.index') }}">&larr; Back to pages</a></div>

<form method="POST" action="{{ route('admin.pages.update', $page) }}" class="card mt-6 grid gap-5 p-5 sm:p-8">@csrf @method('PUT')
    @if($page->key === 'home')
        @foreach($homeFields as $key => [$label, $multi, $help])
            <div><label class="field-label" for="c-{{ $key }}">{{ $label }}</label>
                @if($multi)<textarea id="c-{{ $key }}" name="content[{{ $key }}]" rows="{{ str_ends_with($key, '_items') ? 6 : 3 }}" class="field-input">{{ old("content.$key", $page->content[$key] ?? '') }}</textarea>
                @else<input id="c-{{ $key }}" name="content[{{ $key }}]" value="{{ old("content.$key", $page->content[$key] ?? '') }}" class="field-input">@endif
                @if($help)<p class="mt-1 text-xs">{{ $help }}</p>@endif</div>
        @endforeach
    @else
        <div><label class="field-label" for="body">Page text</label>
            <input id="body" type="hidden" name="body" value="{{ old('body', $page->body) }}">
            <trix-editor input="body" class="trix-content field-input min-h-72 bg-white" aria-label="Page text"></trix-editor>
            @if(in_array($page->key, ['terms', 'privacy', 'cookies']))<p class="mt-1 text-xs">Type <code>{company}</code> wherever the legal company name should appear. These are starter templates: have them reviewed by a qualified professional. If you change the wording materially, update the terms version in <code>config/gotour.php</code>.</p>@endif</div>
    @endif

    <fieldset class="grid gap-4 border-t border-brand/15 pt-5"><legend class="font-semibold text-brand">Search engines</legend>
        <div><label class="field-label" for="seo_title">SEO title</label><input id="seo_title" name="seo_title" value="{{ old('seo_title', $page->seo_title) }}" maxlength="70" class="field-input"></div>
        <div><label class="field-label" for="meta_description">Meta description</label><textarea id="meta_description" name="meta_description" rows="2" maxlength="320" class="field-input">{{ old('meta_description', $page->meta_description) }}</textarea></div>
        <label class="flex items-center gap-2 font-medium text-brand"><input type="hidden" name="noindex" value="0"><input type="checkbox" name="noindex" value="1" class="h-5 w-5 accent-brand" @checked($page->noindex)> Hide this page from search engines (noindex)</label>
    </fieldset>
    <div><button class="btn btn-dark btn-lg">Save page</button></div>
</form>
@endsection
