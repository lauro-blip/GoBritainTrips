@extends('layouts.app')

@section('content')
<section class="section"><div class="container-x">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <h1 class="mt-4 !text-4xl sm:!text-5xl">Travel Guides &amp; Tips</h1>
    @if($posts->isEmpty())
        <p class="mt-6 text-lg">Guides are coming soon. In the meantime, <a class="link" href="{{ route('packages.index') }}">browse our packages</a>.</p>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <article class="card">
                    @if($post->image)<x-picture :src="$post->image" :alt="$post->image_alt ?? $post->title" class="aspect-[3/2] w-full object-cover" />@endif
                    <div class="p-5"><h2 class="!text-2xl"><a class="hover:text-success" href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                        <p class="mt-2 text-sm">{{ $post->excerpt }}</p></div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
    @endif
</div></section>
@endsection
