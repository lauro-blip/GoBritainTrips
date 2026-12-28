<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/** Reads the cookie-less visit counts written by App\Http\Middleware\CountVisit. */
class VisitorStats
{
    /**
     * Unique visitors in a date range. The visitor hash changes every month, so a range is counted month by month and
     * added up: a person visiting in two different months counts once in each (unavoidable without a persistent ID).
     */
    public static function unique(CarbonInterface $from, CarbonInterface $to): int
    {
        $total = 0;
        for ($m = $from->copy()->startOfMonth(); $m <= $to; $m->addMonth()) {
            $a = $m->copy()->max($from)->toDateString();
            $b = $m->copy()->endOfMonth()->min($to)->toDateString();
            $total += (int) DB::table('visitor_days')->whereBetween('day', [$a, $b])->distinct()->count('hash');
        }

        return $total;
    }

    public static function pageViews(CarbonInterface $from, CarbonInterface $to): int
    {
        return (int) DB::table('page_views_daily')->whereBetween('day', [$from->toDateString(), $to->toDateString()])->sum('views');
    }

    /** @return \Illuminate\Support\Collection<string,int> path => views */
    public static function topPages(CarbonInterface $from, CarbonInterface $to, int $n = 8)
    {
        return DB::table('page_views_daily')->whereBetween('day', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('path, sum(views) as v')->groupBy('path')->orderByDesc('v')->limit($n)->pluck('v', 'path')->map(fn ($v) => (int) $v);
    }

    /** Last N calendar months, newest first: label, unique visitors, page views. */
    public static function monthly(int $months = 6): array
    {
        $rows = [];
        for ($i = 0; $i < $months; $i++) {
            $m = now()->subMonthsNoOverflow($i)->startOfMonth();
            $end = $m->copy()->endOfMonth();
            $rows[] = ['label' => $m->format('F Y'), 'unique' => self::unique($m, $end), 'views' => self::pageViews($m, $end)];
        }

        return $rows;
    }
}
