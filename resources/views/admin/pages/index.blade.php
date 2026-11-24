@extends('layouts.admin')
@section('title', 'Pages')

@section('content')
<h1 class="!text-3xl">Pages</h1>
<p class="mt-2 max-w-3xl text-sm">Edit the text and search-engine details for the main pages. Packages, tour types, FAQs and testimonials have their own sections in the menu.</p>
<div class="card mt-6"><ul>
    @foreach($pages as $p)
        <li class="flex items-center justify-between border-b border-brand/10 px-5 py-4 last:border-0">
            <div><a class="link font-semibold" href="{{ route('admin.pages.edit', $p) }}">{{ $p->title }}</a>@if($p->noindex)<span class="ml-2 rounded bg-surface-alt px-2 text-xs">noindex</span>@endif</div>
            <a class="btn btn-outline !min-h-9 !px-3 !py-1" href="{{ route('admin.pages.edit', $p) }}">Edit</a>
        </li>
    @endforeach
</ul></div>
@endsection
