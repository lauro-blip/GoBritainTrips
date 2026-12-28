<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Support\AdminRoles;
use App\Support\GoogleSignIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/** OAuth 2.0 authorization-code flow with PKCE. Matches the verified Google email to an EXISTING admin user; never creates accounts. */
class GoogleAuthController extends Controller
{
    public function redirect(Request $request)
    {
        if (! GoogleSignIn::enabled()) {
            return redirect()->route('admin.login')->withErrors(['login' => 'Google sign-in is not set up.']);
        }

        $verifier = Str::random(64);
        $state = Str::random(40);
        $request->session()->put(['google_state' => $state, 'google_verifier' => $verifier]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => GoogleSignIn::clientId(),
            'redirect_uri' => route('admin.google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email',
            'state' => $state,
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='),
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request)
    {
        $fail = fn (string $m) => redirect()->route('admin.login')->withErrors(['login' => $m]);
        $state = $request->session()->pull('google_state');
        $verifier = $request->session()->pull('google_verifier');

        if (! GoogleSignIn::enabled() || ! $state || ! hash_equals((string) $state, (string) $request->query('state')) || ! $request->query('code')) {
            return $fail('Google sign-in did not complete. Please try again.');
        }

        try {
            $token = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $request->query('code'),
                'client_id' => GoogleSignIn::clientId(),
                'client_secret' => GoogleSignIn::secret(),
                'redirect_uri' => route('admin.google.callback'),
                'grant_type' => 'authorization_code',
                'code_verifier' => $verifier,
            ]);
            $access = $token->successful() ? $token->json('access_token') : null;
            $info = $access ? Http::withToken($access)->timeout(15)->get('https://openidconnect.googleapis.com/v1/userinfo') : null;
        } catch (Throwable) {
            return $fail('Could not reach Google. Please try again.');
        }

        $email = $info && $info->successful() && $info->json('email_verified') ? mb_strtolower((string) $info->json('email')) : null;
        $user = $email ? AdminUser::findByLogin($email) : null;
        if (! $user) {
            return $fail('That Google account is not linked to an admin user. Ask an Admin to add its email address under Users & roles.');
        }

        Auth::guard('admin')->login($user);
        $request->session()->regenerate();
        $request->session()->put('admin_last_activity', time());
        $user->forceFill(['last_login_at' => now()])->saveQuietly();

        return redirect()->intended(route(AdminRoles::homeRoute($user)));
    }
}
