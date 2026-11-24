@if(count($seo->breadcrumbs) > 1)
<nav aria-label="Breadcrumb" class="text-sm">
    <ol class="flex flex-wrap items-center gap-1.5">
        @foreach($seo->breadcrumbs as $c)
            <li class="flex items-center gap-1.5">
                @if(! $loop->last)<a href="{{ $c['url'] }}" class="link">{{ $c['name'] }}</a><span aria-hidden="true">/</span>
                @else<span aria-current="page">{{ $c['name'] }}</span>@endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
