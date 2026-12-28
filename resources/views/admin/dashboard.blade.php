@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Same dashboard as goaustriatours.com / dreamtripsireland: period switcher, KPIs vs the previous period, chart, pipeline, breakdowns, recent enquiries, site health --}}
@php
    $delta = function (int $now, int $before) {
        if ($before === 0) { return $now > 0 ? ['+'.$now.' new', 'up'] : [null, null]; }
        $p = round(($now - $before) / $before * 100);
        return [($p >= 0 ? '+' : '').$p.'% vs previous', $p >= 0 ? 'up' : 'down'];
    };
    [$dTotal, $dTotalDir] = $delta($total, $prevTotal);
    [$dPaid, $dPaidDir] = $delta($paidCount, $prevPaid);
    $attention = $stale + $failedSync;
@endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-[32px]">Dashboard</h1>
    <div class="flex flex-wrap items-center gap-3">
        <div class="inline-flex overflow-hidden rounded-full border border-line bg-white text-sm" role="group" aria-label="Period">
            @foreach($ranges as $r)
                <a href="{{ route('admin.dashboard', ['range' => $r]) }}" class="px-4 py-2 {{ $range === $r ? 'bg-brand text-white' : 'text-brand hover:bg-surface-alt' }}" @if($range === $r) aria-current="true" @endif>{{ $r }} days</a>
            @endforeach
        </div>
        @if(auth('admin')->user()->hasAbility('enquiries.manage'))<a class="btn btn-outline" href="{{ route('admin.enquiries.export') }}">Export enquiries (CSV)</a>@endif
    </div>
</div>

@if($attention > 0)
<div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-950" role="status">
    <p class="font-semibold">Needs your attention</p>
    <ul class="mt-2 space-y-1">
        @if($stale > 0)<li>{{ $stale }} new {{ Str::plural('enquiry', $stale) }} {{ $stale === 1 ? 'has' : 'have' }} waited more than 24 hours. <a class="underline" href="{{ route('admin.enquiries.index', ['status' => 'new']) }}">Open {{ $stale === 1 ? 'it' : 'them' }}</a></li>@endif
        @if($failedSync > 0)<li>{{ $failedSync }} {{ Str::plural('enquiry', $failedSync) }} failed to sync to GoHighLevel or the Google Sheet. <a class="underline" href="{{ route('admin.enquiries.index') }}">Review and retry</a></li>@endif
    </ul>
</div>
@endif

{{-- KPIs --}}
<div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">Enquiries, last {{ $range }} days</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ $total }}</p>
        @if($dTotal)<p class="mt-1 text-sm {{ $dTotalDir === 'up' ? 'text-green-700' : 'text-red-700' }}">{{ $dTotal }}</p>@endif
    </div>
    <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="card p-4 hover:border-brand sm:p-5">
        <p class="text-sm text-ink/70">New, not yet actioned</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ $newCount }}</p>
        <p class="mt-1 text-sm text-ink/70">Open the inbox &rarr;</p>
    </a>
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">From Google Ads</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ $paidCount }}</p>
        <p class="mt-1 text-sm {{ $dPaid ? ($dPaidDir === 'up' ? 'text-green-700' : 'text-red-700') : 'text-ink/70' }}">{{ $dPaid ?: ($total ? round($paidCount / $total * 100).'% of enquiries' : 'No enquiries yet') }}</p>
    </div>
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">Won</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ $won }}</p>
        <p class="mt-1 text-sm text-ink/70">{{ $winRate }}% of enquiries in this period</p>
    </div>
</div>

{{-- Website visitors: first-party, cookie-less counts (App\Http\Middleware\CountVisit). Excludes bots and visitors with Do Not Track / Global Privacy Control. --}}
@php
$chg = fn ($now, $before) => $before ? (($now >= $before ? '+' : '').round(($now - $before) / $before * 100).'% vs previous '.$range.' days') : 'No data for the previous period';
@endphp
<h2 class="mt-8 !text-xl">Website visitors</h2>
<div class="mt-3 grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">Unique visitors, last {{ $range }} days</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ number_format($visitors) }}</p>
        <p class="mt-1 text-sm text-ink/70">{{ $chg($visitors, $prevVisitors) }}</p>
    </div>
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">Page views</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ number_format($pageViews) }}</p>
        <p class="mt-1 text-sm text-ink/70">{{ $chg($pageViews, $prevPageViews) }}</p>
    </div>
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">Visitors who enquired</p>
        <p class="font-serif text-4xl text-brand sm:text-5xl">{{ $visitRate !== null ? $visitRate.'%' : '–' }}</p>
        <p class="mt-1 text-sm text-ink/70">Enquiries per unique visitor</p>
    </div>
    <div class="card p-4 sm:p-5">
        <p class="text-sm text-ink/70">Top pages</p>
        <ul class="mt-1 space-y-0.5 text-sm">
            @forelse($topPages as $path => $v)<li class="flex justify-between gap-2"><span class="truncate">{{ $path }}</span><span class="text-ink/70">{{ number_format($v) }}</span></li>@empty<li class="text-ink/70">No visits recorded yet.</li>@endforelse
        </ul>
    </div>
</div>
<div class="card mt-4 overflow-x-auto p-4 sm:p-5">
    <table class="w-full text-left text-sm">
        <caption class="mb-2 text-left text-sm font-semibold">Monthly visitors</caption>
        <thead><tr><th scope="col" class="py-1 pr-4">Month</th><th scope="col" class="py-1 pr-4 text-right">Unique visitors</th><th scope="col" class="py-1 text-right">Page views</th></tr></thead>
        <tbody>@foreach($monthly as $m)<tr class="border-t border-line"><th scope="row" class="py-1 pr-4 font-normal">{{ $m['label'] }}</th><td class="py-1 pr-4 text-right">{{ number_format($m['unique']) }}</td><td class="py-1 text-right">{{ number_format($m['views']) }}</td></tr>@endforeach</tbody>
    </table>
    <p class="mt-3 text-xs text-ink/70">Counted without cookies; no IP address is stored. A visitor who returns in a later month counts again in that month. Bots and people sending Do Not Track or Global Privacy Control are not counted. Counting started when this feature went live.</p>
</div>

{{-- chart + pipeline --}}
<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <section class="card min-w-0 p-4 sm:p-5 lg:col-span-2" aria-labelledby="chart-h">
        <h2 id="chart-h" class="!text-2xl">Enquiries per day</h2>
        @if($total === 0)
            <p class="py-10 text-center text-ink/70">No enquiries in this period yet.</p>
        @else
            @php $n = $days->count(); $bw = 600 / $n; @endphp
            <svg viewBox="0 0 600 170" class="mt-3 w-full" role="img" aria-label="Bar chart of enquiries per day">
                @foreach([0.25, 0.5, 0.75, 1] as $g)<line x1="0" x2="600" y1="{{ 140 - 120 * $g }}" y2="{{ 140 - 120 * $g }}" stroke="#E5E1DA" stroke-width="1"/>@endforeach
                @foreach($days->values() as $i => $d)
                    @php $h = $d['count'] ? max(3, 120 * $d['count'] / $maxDay) : 0; @endphp
                    <rect x="{{ $i * $bw + $bw * 0.15 }}" y="{{ 140 - $h }}" width="{{ $bw * 0.7 }}" height="{{ $h }}" rx="2" class="fill-brand"><title>{{ $d['label'] }}: {{ $d['count'] }}</title></rect>
                @endforeach
                <text x="0" y="162" font-size="14" fill="#6b6b6b">{{ $days->first()['label'] }}</text>
                <text x="600" y="162" font-size="14" fill="#6b6b6b" text-anchor="end">{{ $days->last()['label'] }}</text>
                <text x="600" y="14" font-size="14" fill="#6b6b6b" text-anchor="end">max {{ $maxDay }} / day</text>
            </svg>
        @endif
    </section>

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
</div>

{{-- breakdowns --}}
<div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
    @foreach([['Where they came from', $bySource, 'Source / medium (latest touch)'], ['Campaigns', $byCampaign, 'utm_campaign'], ['Forms', $byForm, 'Which form was used'], ['Popular journeys', $byPackage, 'Enquiries naming a package']] as [$title, $rows, $hint])
        <section class="card p-4 sm:p-5">
            <h2 class="!text-xl">{{ $title }}</h2>
            <p class="text-xs text-ink/70">{{ $hint }}</p>
            @if($rows->isEmpty())
                <p class="mt-4 text-sm text-ink/70">Nothing yet.</p>
            @else
                @php $mx = max(1, $rows->max()); @endphp
                <ul class="mt-3 space-y-2.5 text-sm">
                    @foreach($rows as $label => $c)
                        <li>
                            <div class="flex justify-between gap-3"><span class="truncate" title="{{ $label }}">{{ $label }}</span><b>{{ $c }}</b></div>
                            <div class="mt-1 h-1.5 rounded-full bg-surface-alt"><div class="h-1.5 rounded-full bg-accent" style="width: {{ round($c / $mx * 100) }}%"></div></div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endforeach
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    {{-- recent --}}
    <section class="min-w-0 xl:col-span-2" aria-labelledby="recent-h">
        <div class="mb-3 flex items-end justify-between"><h2 id="recent-h" class="!text-3xl">Recent enquiries</h2><a class="link text-sm" href="{{ route('admin.enquiries.index') }}">View all</a></div>
        <div class="card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr><th class="p-3">When</th><th class="p-3">Name</th><th class="hidden p-3 sm:table-cell">Form</th><th class="hidden p-3 md:table-cell">Source</th><th class="p-3">Status</th></tr></thead>
                <tbody>
                @forelse($recent as $e)
                    <tr class="border-t border-line">
                        <td class="whitespace-nowrap p-3" title="{{ $e->created_at->format('j M Y H:i') }}">{{ $e->created_at->diffForHumans() }}</td>
                        <td class="p-3"><a class="link" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->fullName() }}</a><span class="block text-xs text-ink/70">{{ $e->package_name ?: $e->email }}</span></td>
                        <td class="hidden p-3 sm:table-cell">{{ \App\Http\Controllers\Admin\DashboardController::formLabel($e->form_name) }}</td>
                        <td class="hidden p-3 md:table-cell">{{ \App\Http\Controllers\Admin\DashboardController::sourceLabel($e) }}</td>
                        <td class="p-3"><span class="pill pill-{{ $e->status }}">{{ $e->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-ink/70">No enquiries yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- site health + quick links --}}
    <section class="min-w-0" aria-labelledby="setup-h">
        <h2 id="setup-h" class="mb-3 !text-3xl">Site health</h2>
        <ul class="card divide-y divide-line text-sm">
            @foreach($checks as $c)
                <li class="flex items-start gap-3 p-3">
                    <span class="mt-0.5 inline-grid h-5 w-5 flex-none place-items-center rounded-full text-xs font-bold {{ $c['ok'] ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-900' }}" aria-hidden="true">{{ $c['ok'] ? '✓' : '!' }}</span>
                    <div class="min-w-0">
                        <p class="{{ $c['ok'] ? '' : 'font-semibold' }}">{{ $c['label'] }}<span class="sr-only">: {{ $c['ok'] ? 'done' : 'needs attention' }}</span></p>
                        @unless($c['ok'])<p class="text-ink/70">{{ $c['hint'] }} @if($c['route'])<a class="link" href="{{ route($c['route']) }}">Fix</a>@endif</p>@endunless
                    </div>
                </li>
            @endforeach
        </ul>
        <div class="mt-4 flex flex-wrap gap-2">
            <a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('admin.packages.create') }}">New package</a>
            <a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('admin.quiz.index') }}">Edit the quiz</a>
            @if($home = \App\Models\Page::where('key', 'home')->first())<a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('admin.pages.edit', $home) }}">Home page text</a>@endif
            <a class="btn btn-outline !min-h-9 !px-4 !py-1.5" href="{{ route('home') }}" target="_blank" rel="noopener">View site</a>
        </div>
    </section>
</div>
@endsection
