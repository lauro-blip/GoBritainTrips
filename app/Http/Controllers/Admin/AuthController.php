<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Support\AdminRoles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    /** Sign in with email OR username. 5 failed attempts per minute per login + IP (limiter "admin-login"). */
    public function login(Request $request)
    {
        $data = $request->validate(['login' => ['required', 'string', 'max:255'], 'password' => ['required', 'string']], [
            'login.required' => 'Enter your email or username.',
            'password.required' => 'Enter your password.',
        ]);

        $key = 'admin-login:'.mb_strtolower(trim($data['login'])).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $wait = RateLimiter::availableIn($key);

            // Rendered (not redirected) so the 429 status reaches the browser and the form keeps what was typed.
            return response()->view('admin.login', [
                'throttled' => 'Too many sign-in attempts. Try again in '.($wait > 60 ? ceil($wait / 60).' minutes' : $wait.' seconds').'.',
                'login' => $data['login'],
            ], 429);
        }

        $user = AdminUser::findByLogin($data['login']);
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['login' => 'These details do not match our records.'])->onlyInput('login');
        }

        RateLimiter::clear($key);
        Auth::guard('admin')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        return redirect()->intended(route(AdminRoles::homeRoute($user)));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
