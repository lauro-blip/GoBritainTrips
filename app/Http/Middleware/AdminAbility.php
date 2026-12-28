<?php

namespace App\Http\Middleware;

use App\Support\AdminRoles;
use Closure;
use Illuminate\Http\Request;

/** Route middleware `ability:content` etc. See App\Support\AdminRoles for the role table. */
class AdminAbility
{
    public function handle(Request $request, Closure $next, string $ability)
    {
        $user = $request->user('admin');

        if ($user && $user->hasAbility($ability)) {
            return $next($request);
        }

        $home = AdminRoles::homeRoute($user);
        $target = route($home);
        // Never redirect to the page being refused (would loop).
        if (! $user || $request->routeIs($home) || $request->url() === $target) {
            abort(403, 'Your role does not have access to this screen.');
        }

        return redirect($target)->with('error', 'Your role ('.($user->roleLabel()).') does not have access to that screen.');
    }
}
