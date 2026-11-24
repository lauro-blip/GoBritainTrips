@extends('layouts.app')

@section('content')
<section class="bg-surface py-12">
    <div class="container-x">
        @include('partials.breadcrumbs', ['seo' => $seo])
        <h1 class="mt-4">England &amp; Wales Tour Packages</h1>
        <p class="mt-3 max-w-2xl text-lg">Choose a trip below, or tell us what you have in mind and we will tailor one for you.</p>

        <form method="GET" action="{{ route('packages.index') }}" class="mt-8 flex flex-wrap items-end gap-4" aria-label="Filter packages">
            <div>
                <label for="f-type" class="field-label">Tour type</label>
                <select id="f-type" name="type" class="field-input min-w-52" onchange="this.form.submit()">
                    <option value="">All tour types</option>
                    @foreach($tourTypes as $t)<option value="{{ $t->slug }}" @selected($activeType?->id === $t->id)>{{ $t->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label for="f-dest" class="field-label">Destination</label>
                <select id="f-dest" name="destination" class="field-input min-w-52" onchange="this.form.submit()">
                    <option value="">All destinations</option>
                    @foreach($destinations as $d)<option value="{{ $d->slug }}" @selected($activeDestination?->id === $d->id)>{{ $d->name }}</option>@endforeach
                </select>
            </div>
            <noscript><button class="btn btn-dark">Filter</button></noscript>
            @if($activeType || $activeDestination)<a href="{{ route('packages.index') }}" class="link pb-3 text-sm">Clear filters</a>@endif
        </form>
    </div>
</section>

<section class="section">
    <div class="container-x">
        @if($packages->isEmpty())
            <p class="text-lg">No packages match those filters yet. <a class="link" href="{{ route('contact') }}">Tell us what you want</a> and we will plan it for you.</p>
        @else
            <p class="mb-6 text-sm" role="status">{{ $packages->count() }} {{ \Illuminate\Support\Str::plural('package', $packages->count()) }}</p>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($packages as $p)<x-package-card :package="$p" />@endforeach
            </div>
        @endif
    </div>
</section>
@endsection
