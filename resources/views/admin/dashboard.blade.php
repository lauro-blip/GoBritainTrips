@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Same layout as the goaustriatours.com admin dashboard: attention box, KPI cards, pipeline, recent enquiries --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-[32px]">Dashboard</h1>
    <a class="btn btn-outline" href="{{ route('admin.enquiries.export') }}">Export enquiries (CSV)</a>
</div>

@if($unactioned + $ghlFailed > 0)
<div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-950" role="status">
    <p class="font-semibold">Needs your attention</p>
    <ul class="mt-2 space-y-1">
        @if($unactioned > 0)<li>{{ $unactioned }} new {{ Str::plural('enquiry', $unactioned) }} {{ $unactioned === 1 ? 'has' : 'have' }} waited more than 24 hours. <a class="underline" href="{{ route('admin.enquiries.index', ['status' => 'new']) }}">Open {{ $unactioned === 1 ? 'it' : 'them' }}</a></li>@endif
        @if($ghlFailed > 0)<li>{{ $ghlFailed }} {{ Str::plural('enquiry', $ghlFailed) }} failed to sync to GoHighLevel. <a class="underline" href="{{ route('admin.enquiries.index') }}">Review and retry</a></li>@endif
    </ul>
</div>
@endif

{{-- KPIs --}}
<div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">Enquiries this week</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ $thisWeek }}</p>
        <p class="mt-1 text-sm text-ink/70">{{ $total }} in total</p>
    </div>
    <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="card p-4 hover:border-brand sm:p-5">
        <p class="text-sm text-ink/70">New, not yet actioned</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ $new }}</p>
        <p class="mt-1 text-sm text-ink/70">Open the inbox &rarr;</p>
    </a>
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">New for over 24 hours</p>
        <p class="font-serif text-4xl sm:text-5xl {{ $unactioned ? 'text-amber-700' : 'text-brand' }}">{{ $unactioned }}</p>
        <p class="mt-1 text-sm text-ink/70">Reply within a day</p>
    </div>
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">GHL sync failed</p>
        <p class="font-serif text-4xl sm:text-5xl {{ $ghlFailed ? 'text-danger' : 'text-brand' }}">{{ $ghlFailed }}</p>
        <p class="mt-1 text-sm text-ink/70">{{ $ghlFailed ? 'Retry from the enquiry' : 'All good' }}</p>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    {{-- recent --}}
    <section class="min-w-0 xl:col-span-2" aria-labelledby="recent-h">
        <div class="mb-3 flex items-end justify-between"><h2 id="recent-h" class="!text-3xl">Recent enquiries</h2><a class="link text-sm" href="{{ route('admin.enquiries.index') }}">View all</a></div>
        <div class="card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr><th class="p-3">When</th><th class="p-3">Name</th><th class="hidden p-3 sm:table-cell">Form</th><th class="hidden p-3 md:table-cell">Package</th><th class="p-3">Status</th></tr></thead>
                <tbody>
                @forelse($recent as $e)
                    <tr class="border-t border-line">
                        <td class="whitespace-nowrap p-3" title="{{ $e->created_at->format('j M Y H:i') }}">{{ $e->created_at->diffForHumans() }}</td>
                        <td class="p-3"><a class="link" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->fullName() }}</a><span class="block text-xs text-ink/70">{{ $e->email }}</span></td>
                        <td class="hidden p-3 sm:table-cell">{{ $e->form_name }}</td>
                        <td class="hidden p-3 md:table-cell">{{ $e->package_name ?: '-' }}</td>
                        <td class="p-3"><span class="pill pill-{{ $e->status }}">{{ $e->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-ink/70">No enquiries yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="min-w-0 space-y-6">
        {{-- pipeline --}}
        <section class="card p-4 sm:p-5" aria-labelledby="funnel-h">
            <h2 id="funnel-h" class="!text-2xl">Pipeline</h2>
            <ul class="mt-3 space-y-3 text-sm">
                @foreach($statuses as $s => $c)
                    <li>
                        <div class="flex justify-between"><a class="link capitalize" href="{{ route('admin.enquiries.index', ['status' => $s]) }}">{{ $s }}</a><span>{{ $c }}</span></div>
                        <div class="mt-1 h-2 rounded-full bg-surface-alt"><div class="h-2 rounded-full {{ $s === 'won' ? 'bg-green-600' : ($s === 'lost' ? 'bg-red-400' : 'bg-brand') }}" style="width: {{ $total ? round($c / $total * 100) : 0 }}%"></div></div>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- quick links --}}
        <section class="card p-4 sm:p-5" aria-labelledby="quick-h">
            <h2 id="quick-h" class="!text-2xl">Quick links</h2>
            <div class="mt-4 flex flex-wrap gap-2">
                <a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('admin.packages.create') }}">New package</a>
                <a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('admin.quiz.index') }}">Edit the quiz</a>
                @if($home = \App\Models\Page::where('key', 'home')->first())<a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('admin.pages.edit', $home) }}">Home page text</a>@endif
                <a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('admin.settings.edit') }}">Site settings</a>
                <a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('home') }}" target="_blank" rel="noopener">View site</a>
            </div>
        </section>
    </div>
</div>
@endsection
