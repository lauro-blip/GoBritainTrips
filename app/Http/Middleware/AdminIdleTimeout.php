<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Signs an admin out after N idle minutes (Admin > Security; default 120, never more than the server session lifetime). */
class AdminIdleTimeout
{
    public static function minutes(): int
    {
        $max = max(5, (int) config('session.lifetime'));

        return min($max, max(5, (int) Setting::get('admin_idle_minutes', 120)));
    }

    public function handle(Request $request, Closure $next)
    {
        $limit = self::minutes() * 60;
        $last = (int) $request->session()->get('admin_last_activity', 0);

        if ($last && time() - $last > $limit) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['login' => 'You were signed out after '.self::minutes().' minutes of inactivity. Please sign in again.']);
        }

        $request->session()->put('admin_last_activity', time());

        return $next($request);
    }
}
