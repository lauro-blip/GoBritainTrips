<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Throwable;

/** Admin > GoHighLevel: the Private Integration Token (PIT) and Location ID. Values saved here override the .env ones. */
class GhlController extends Controller
{
    public function edit()
    {
        $saved = GhlClient::savedToken();

        return view('admin.ghl', [
            'on' => GhlClient::enabled(),
            'locationId' => Setting::get('ghl_location_id', ''),
            'tokenHint' => $saved ? '...'.substr($saved, -4) : null,
            'envLocation' => filled(config('gotour.ghl.location_id')),
            'envToken' => filled(config('gotour.ghl.token')),
            'hasSaved' => filled(Setting::get('ghl_api_token')) || filled(Setting::get('ghl_location_id')),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'ghl_location_id' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9]+$/'],
            'ghl_api_token' => ['nullable', 'string', 'max:600', 'regex:/^\S+$/'],
        ], [
            'ghl_location_id.regex' => 'The Location ID is letters and numbers only, with no spaces.',
            'ghl_api_token.regex' => 'The token must not contain spaces or line breaks.',
        ]);

        $oldLocation = GhlClient::resolvedLocationId();

        if ($request->boolean('clear')) {
            Setting::put('ghl_api_token', null);
            Setting::put('ghl_location_id', null);
            $message = 'Saved GoHighLevel values removed. Any values in the server .env file are used instead.';
        } else {
            if (filled($data['ghl_api_token'] ?? null)) {
                Setting::put('ghl_api_token', Crypt::encryptString($data['ghl_api_token']));
            }
            Setting::put('ghl_location_id', filled($data['ghl_location_id'] ?? null) ? $data['ghl_location_id'] : null);
            $message = 'GoHighLevel settings saved. Use "Test connection" to check them.';
        }

        Cache::forget(GhlClient::fieldCacheKey($oldLocation));
        Cache::forget(GhlClient::fieldCacheKey(GhlClient::resolvedLocationId()));

        return back()->with('status', $message);
    }

    /** Read-only check: lists the contact custom fields. Creates nothing in GoHighLevel. */
    public function test()
    {
        if (! GhlClient::enabled()) {
            return back()->withErrors(['ghl' => 'Save both the token and the Location ID first.']);
        }

        try {
            $fields = (new GhlClient)->fieldIds(fresh: true);
        } catch (Throwable $e) {
            return back()->withErrors(['ghl' => 'GoHighLevel rejected the connection: '.$e->getMessage()]);
        }

        $missing = count(array_diff(array_keys(GhlFields::all()), array_keys($fields)));
        $note = $missing
            ? " {$missing} expected custom fields are missing: use \"Create missing fields\" below."
            : ' All expected custom fields exist.';

        return back()->with('status', 'Connected. Found '.count($fields).' custom fields.'.$note);
    }

    /** Same as `php artisan ghl:setup`: creates the custom fields this site writes; existing ones are skipped. */
    public function createFields()
    {
        if (! GhlClient::enabled()) {
            return back()->withErrors(['ghl' => 'Save both the token and the Location ID first.']);
        }

        try {
            $ghl = new GhlClient;
            $existing = $ghl->fieldIds(true);
            $created = 0;
            foreach (GhlFields::all() as $name => $type) {
                if (! isset($existing[$name])) {
                    $ghl->createField($name, $type);
                    $created++;
                }
            }
            $ghl->fieldIds(true);
        } catch (Throwable $e) {
            return back()->withErrors(['ghl' => 'Could not create the fields: '.$e->getMessage().' (the token needs the custom field read and write scopes).']);
        }

        return back()->with('status', "Created {$created} custom fields in GoHighLevel. Existing ones were left alone.");
    }
}
