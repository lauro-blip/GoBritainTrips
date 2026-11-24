<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Stores marketing attribution for 30 days:
 *  - gt_first: written once, on the visitor's first touch (landing page + referrer + any UTM/click IDs)
 *  - gt_last:  rewritten whenever a request carries UTM params or a click ID (latest campaign touch)
 */
class CaptureTracking
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && ! $request->is('admin*') && ! $request->expectsJson()) {
            $params = collect(config('gotour.tracking_params'))
                ->mapWithKeys(fn ($k) => [$k => $this->clean($request->query($k))])
                ->filter()->all();

            $minutes = config('gotour.tracking_days') * 24 * 60;
            $referrer = $this->referrer($request);

            if (! $request->cookie('gt_first')) {
                Cookie::queue('gt_first', json_encode($params + [
                    'referrer' => $referrer,
                    'landing_page' => mb_substr($request->fullUrl(), 0, 500),
                    'captured_at' => now()->toIso8601String(),
                ]), $minutes, '/', null, null, true, false, 'Lax');
            }

            if ($params) {
                Cookie::queue('gt_last', json_encode($params + [
                    'referrer' => $referrer,
                    'landing_page' => mb_substr($request->fullUrl(), 0, 500),
                    'captured_at' => now()->toIso8601String(),
                ]), $minutes, '/', null, null, true, false, 'Lax');
            }
        }

        return $next($request);
    }

    private function clean(mixed $v): ?string
    {
        return is_string($v) && $v !== '' ? mb_substr(strip_tags($v), 0, 255) : null;
    }

    /** External referrers only (ignore our own host). */
    private function referrer(Request $request): ?string
    {
        $ref = $request->headers->get('referer');
        if (! $ref || parse_url($ref, PHP_URL_HOST) === $request->getHost()) {
            return null;
        }

        return mb_substr($ref, 0, 500);
    }
}
