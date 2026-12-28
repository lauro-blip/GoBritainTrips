<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Stores marketing attribution for 30 days, but ONLY after the visitor accepted marketing cookies in the banner
 * (cookie gbt_consent, m=1) and never when the browser sends Global Privacy Control. Without consent the cookies are
 * not written, and existing ones are removed.
 *  - gt_first: written once, on the visitor's first touch (landing page + referrer + any UTM/click IDs)
 *  - gt_last:  rewritten whenever a request carries UTM params or a click ID (latest campaign touch)
 */
class CaptureTracking
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('GET') && ! $request->is('admin*') && ! $request->expectsJson()) {
            if (! self::marketingAllowed($request)) {
                foreach (['gt_first', 'gt_last'] as $name) {
                    if ($request->cookies->has($name)) {
                        Cookie::queue(Cookie::forget($name));
                    }
                }

                return $next($request);
            }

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

    /** True when the visitor chose "marketing" in the cookie banner (and GPC is not signalling an opt-out). */
    public static function marketingAllowed(Request $request): bool
    {
        if ($request->headers->get('Sec-GPC') === '1') {
            return false;
        }
        $c = json_decode((string) $request->cookies->get('gbt_consent'), true);

        return is_array($c) && ! empty($c['m']);
    }

    private function clean(mixed $v): ?string
    {
        return is_string($v) && $v !== '' ? mb_substr(strip_tags($v), 0, 255) : null;
    }

    /** External referrers only (ignore our own host). */
    private function referrer(Request $request): ?string
    {
        // The late capture request (sent when the visitor accepts the banner) carries the page's real referrer.
        $ref = $request->headers->get('X-Gbt-Referrer') ?: $request->headers->get('referer');
        if (! $ref || parse_url($ref, PHP_URL_HOST) === $request->getHost()) {
            return null;
        }

        return mb_substr($ref, 0, 500);
    }
}
