<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * First-party, cookie-less visit counter for Admin > Dashboard. After the response has been sent it adds one page view
 * and records the visitor for the day as a one-way hash (HMAC of IP + browser, keyed per calendar month). No cookie is
 * set, no IP address or user agent is stored, and visitors cannot be followed across months. Skipped for bots, the
 * admin, AJAX/JSON, non-HTML responses and visitors sending Global Privacy Control or Do Not Track.
 */
class CountVisit
{
    public const KEEP_MONTHS = 25;

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            if (! $this->countable($request, $response)) {
                return;
            }

            $day = now()->toDateString();
            $path = '/'.trim(mb_substr($request->path(), 0, 180), '/');

            DB::table('visitor_days')->insertOrIgnore(['day' => $day, 'hash' => self::hash($request->ip(), (string) $request->userAgent())]);
            DB::table('page_views_daily')->insertOrIgnore(['day' => $day, 'path' => $path, 'views' => 0]);
            DB::table('page_views_daily')->where('day', $day)->where('path', $path)->increment('views');

            if (random_int(1, 200) === 1) {
                $cut = now()->subMonths(self::KEEP_MONTHS)->toDateString();
                DB::table('visitor_days')->where('day', '<', $cut)->delete();
                DB::table('page_views_daily')->where('day', '<', $cut)->delete();
            }
        } catch (Throwable) {
            // Statistics must never break a page.
        }
    }

    public static function hash(?string $ip, string $userAgent, ?string $month = null): string
    {
        $key = hash_hmac('sha256', $month ?? now()->format('Y-m'), (string) config('app.key'));

        return substr(hash_hmac('sha256', $ip.'|'.$userAgent, $key), 0, 32);
    }

    private function countable(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->headers->has('X-Gbt-Capture') || $response->getStatusCode() !== 200 || $request->ajax() || $request->expectsJson() || $request->is('admin*', 'build/*', 'up')) {
            return false;
        }
        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return false;
        }
        if ($request->headers->get('Sec-GPC') === '1' || $request->headers->get('DNT') === '1') {
            return false;
        }
        $ua = (string) $request->userAgent();

        return $ua !== '' && ! preg_match('/bot|crawl|spider|slurp|headless|lighthouse|pagespeed|preview|monitor|uptime|curl|wget|python|axios|httpclient|facebookexternalhit/i', $ua);
    }
}
