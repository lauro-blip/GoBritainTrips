<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\AdminIdleTimeout;
use App\Models\Setting;
use App\Support\GoogleSignIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

/** Admin > Security: automatic sign-out and Google sign-in. Admin role only. */
class SecurityController extends Controller
{
    public function edit()
    {
        $secret = GoogleSignIn::secret();

        return view('admin.security', [
            'minutes' => AdminIdleTimeout::minutes(),
            'serverMax' => max(5, (int) config('session.lifetime')),
            'clientId' => GoogleSignIn::clientId(),
            'secretHint' => $secret ? '...'.substr($secret, -4) : null,
            'googleOn' => GoogleSignIn::enabled(),
            'redirectUri' => route('admin.google.callback'),
        ]);
    }

    public function update(Request $request)
    {
        $max = max(5, (int) config('session.lifetime'));
        $data = $request->validate([
            'admin_idle_minutes' => ['required', 'integer', 'min:5', 'max:'.$max],
            'google_client_id' => ['nullable', 'string', 'max:200', 'regex:/^\S+$/'],
            'google_client_secret' => ['nullable', 'string', 'max:200', 'regex:/^\S+$/'],
        ], [
            'admin_idle_minutes.max' => 'The server keeps sessions for at most '.$max.' minutes (SESSION_LIFETIME), so the limit cannot be longer than that.',
            'google_client_id.regex' => 'The client ID must not contain spaces.',
            'google_client_secret.regex' => 'The client secret must not contain spaces.',
        ]);

        Setting::put('admin_idle_minutes', (string) $data['admin_idle_minutes']);

        if ($request->boolean('clear_google')) {
            Setting::put('google_client_id', null);
            Setting::put('google_client_secret', null);
        } else {
            Setting::put('google_client_id', filled($data['google_client_id'] ?? null) ? $data['google_client_id'] : null);
            if (filled($data['google_client_secret'] ?? null)) {
                Setting::put('google_client_secret', Crypt::encryptString($data['google_client_secret']));
            }
        }

        return back()->with('status', 'Security settings saved.');
    }
}
