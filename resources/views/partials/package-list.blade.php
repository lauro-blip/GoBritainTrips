{{-- Package cards + pagination. Rendered inside [data-ajax-list]; app.js swaps this fragment when a pagination link is clicked
     (the controllers return just this partial for X-Requested-With requests). Plain links still work without JS. --}}
@if(! empty($showCount))
    <p class="mb-6 text-sm" role="status">{{ $packages->total() }} {{ \Illuminate\Support\Str::plural('package', $packages->total()) }}</p>
@endif
<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($packages as $p)<x-package-card :package="$p" />@endforeach
</div>
{{ $packages->links('partials.pagination') }}
