@if ($paginator->hasPages())
    <nav class="mt-12 flex flex-wrap items-center justify-center gap-2 font-serif" role="navigation" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="flex h-11 w-11 items-center justify-center border border-accent/60 text-ink/40" aria-disabled="true">&lt;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-11 w-11 items-center justify-center border border-accent text-brand hover:bg-surface-alt" aria-label="Previous page">&lt;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-ink/60" aria-hidden="true">{{ $element }}</span>
            @elseif (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="flex h-11 w-11 items-center justify-center bg-success font-sans text-sm font-bold text-white" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="flex h-11 w-11 items-center justify-center bg-surface-alt text-brand hover:bg-accent-light" aria-label="Page {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-11 w-11 items-center justify-center border border-accent text-brand hover:bg-surface-alt" aria-label="Next page">&gt;</a>
        @else
            <span class="flex h-11 w-11 items-center justify-center border border-accent/60 text-ink/40" aria-disabled="true">&gt;</span>
        @endif
    </nav>
@endif
