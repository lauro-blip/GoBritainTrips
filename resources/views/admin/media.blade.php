@extends('layouts.admin')
@section('title', 'Media')

@section('content')
<h1 class="!text-3xl">Media library</h1>
<p class="mt-2 max-w-3xl text-sm">Upload JPG, PNG or WebP images up to 8MB. They are resized and converted to WebP with several sizes automatically. Alt text is required.</p>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.media.store') }}" class="card mt-6 grid gap-3 p-5 sm:grid-cols-[1fr_1fr_auto] sm:items-end">@csrf
    <div><label class="field-label" for="image">Image</label><input id="image" type="file" name="image" required accept="image/jpeg,image/png,image/webp" class="field-input !py-2"></div>
    <div><label class="field-label" for="alt">Alt text *</label><input id="alt" name="alt" required maxlength="200" class="field-input"></div>
    <button class="btn btn-dark">Upload</button>
</form>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @forelse($items as $m)
        <figure class="card p-3">
            <x-picture :src="$m->path" :alt="$m->alt" class="aspect-[3/2] w-full rounded object-cover" sizes="300px" />
            <figcaption class="mt-2 text-xs"><p>{{ $m->alt }}</p><p class="mt-1 break-all">{{ asset_img($m->path) }}</p></figcaption>
            <form method="POST" action="{{ route('admin.media.destroy', $m) }}" data-confirm="Delete this image?" class="mt-2">@csrf @method('DELETE')<button class="text-sm text-danger underline">Delete</button></form>
        </figure>
    @empty<p>No uploads yet.</p>@endforelse
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
