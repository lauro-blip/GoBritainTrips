@extends('layouts.admin')
@section('title', $c['plural'])

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-3xl">{{ $c['plural'] }}</h1>
    <a href="{{ route($c['route'].'.create') }}" class="btn btn-primary">Add {{ strtolower($c['label']) }}</a>
</div>
@if(! empty($c['help']))<p class="mt-2 max-w-3xl text-sm">{{ $c['help'] }}</p>@endif

<div class="card mt-6 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-surface-alt"><tr>
            @foreach($c['columns'] as $heading)<th class="px-4 py-3">{{ $heading }}</th>@endforeach
            <th class="px-4 py-3 text-right">Actions</th>
        </tr></thead>
        <tbody>
        @forelse($items as $item)
            <tr class="border-t border-brand/10">
                @foreach($c['columns'] as $field => $heading)
                    @php($v = data_get($item, $field))
                    <td class="px-4 py-3 {{ $loop->first ? 'font-medium text-brand' : '' }}">
                        @if($loop->first)<a class="link" href="{{ route($c['route'].'.edit', $item) }}">{{ $v }}</a>
                        @elseif(is_bool($v))<span @class(['rounded-full px-2 py-0.5 text-xs font-semibold', 'bg-success/10 text-success' => $v, 'bg-surface-alt' => ! $v])>{{ $v ? 'Yes' : 'No' }}</span>
                        @elseif($v instanceof \Carbon\CarbonInterface){{ $v->format('j M Y') }}
                        @else{{ $v ?? '-' }}@endif
                    </td>
                @endforeach
                <td class="px-4 py-3">
                    {{-- Row buttons: small rounded buttons on one line, filled Edit (goaustriatours.com admin style) --}}
                    <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                        @if($c['reorder'] ?? false)
                            <form method="POST" action="{{ route($c['route'].'.move', [$item, 'dir' => 'up']) }}">@csrf<button class="rounded border border-line bg-white px-2 py-1 hover:border-brand" aria-label="Move up" title="Move up">&uarr;</button></form>
                            <form method="POST" action="{{ route($c['route'].'.move', [$item, 'dir' => 'down']) }}">@csrf<button class="rounded border border-line bg-white px-2 py-1 hover:border-brand" aria-label="Move down" title="Move down">&darr;</button></form>
                        @endif
                        @if($c['duplicate'] ?? false)
                            <form method="POST" action="{{ route($c['route'].'.duplicate', $item) }}">@csrf<button class="rounded border border-line bg-white px-3 py-1 hover:border-brand">Duplicate</button></form>
                        @endif
                        <a class="rounded bg-brand px-3 py-1 text-white hover:bg-brand-dark" href="{{ route($c['route'].'.edit', $item) }}">Edit</a>
                        <form method="POST" action="{{ route($c['route'].'.destroy', $item) }}" data-confirm="Delete this {{ strtolower($c['label']) }}? This cannot be undone.">@csrf @method('DELETE')
                            <button class="rounded border border-red-300 bg-white px-3 py-1 text-red-800 hover:bg-red-50">Delete</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($c['columns']) + 1 }}" class="px-4 py-6">Nothing here yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
