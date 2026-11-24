@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1 class="!text-3xl">Dashboard</h1>
<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([['Enquiries this week', $thisWeek, null], ['New (not yet contacted)', $new, route('admin.enquiries.index', ['status' => 'new'])], ['New for over 24 hours', $unactioned, route('admin.enquiries.index', ['status' => 'new'])], ['GHL sync failed', $ghlFailed, null]] as [$label, $n, $href])
        <div class="card p-5"><p class="text-sm">{{ $label }}</p><p class="mt-1 font-serif text-4xl font-semibold {{ $label === 'GHL sync failed' && $n ? 'text-danger' : 'text-brand' }}">{{ $n }}</p>
            @if($href)<a class="link text-sm" href="{{ $href }}">View</a>@endif</div>
    @endforeach
</div>

<div class="mt-8 grid gap-8 lg:grid-cols-[1fr_16rem]">
    <section class="card p-5">
        <h2 class="!text-2xl">Recent enquiries</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="border-b border-brand/15"><th class="py-2 pr-3">Date</th><th class="pr-3">Name</th><th class="pr-3">Form</th><th class="pr-3">Package</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($recent as $e)
                    <tr class="border-b border-brand/10">
                        <td class="py-2 pr-3 whitespace-nowrap">{{ $e->created_at->format('j M, H:i') }}</td>
                        <td class="pr-3"><a class="link" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->fullName() }}</a></td>
                        <td class="pr-3">{{ $e->form_name }}</td><td class="pr-3">{{ $e->package_name ?: '-' }}</td>
                        <td><span class="rounded-full bg-surface-alt px-2 py-0.5 text-xs font-semibold capitalize">{{ $e->status }}</span></td>
                    </tr>
                @empty<tr><td colspan="5" class="py-4">No enquiries yet.</td></tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="card p-5"><h2 class="!text-2xl">Quick links</h2>
        <ul class="mt-3 space-y-2 text-sm">
            <li><a class="link" href="{{ route('admin.packages.create') }}">Add a package</a></li>
            <li><a class="link" href="{{ route('admin.quiz.index') }}">Edit the quiz</a></li>
            <li><a class="link" href="{{ route('admin.pages.edit', \App\Models\Page::where('key', 'home')->first()) }}">Edit home page text</a></li>
            <li><a class="link" href="{{ route('admin.settings.edit') }}">Site settings</a></li>
            <li><a class="link" href="{{ route('admin.enquiries.export') }}">Export enquiries (CSV)</a></li>
        </ul></section>
</div>
@endsection
