<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageStore;
use Illuminate\Http\Request;

/**
 * Admin > Trust & tracking (same screen as goaustriatours.com): how to reach you, who you are, memberships, review proof,
 * the response promise and every tracking ID. Anything left blank (or still holding a "[CONFIRM" placeholder) is simply not shown on the site.
 */
class TrustController extends Controller
{
    /** group => [key => [label, type]] */
    public const GROUPS = [
        'Reach us (top bar, footer, contact page, mobile call button)' => [
            'phone' => ['Phone, as displayed (e.g. +1 800 555 0100)', 'text'],
            'phone_tel' => ['Phone for tap-to-call (digits and +, no spaces, e.g. +18005550100). Blank = no call button and no link.', 'text'],
            'email' => ['Public email', 'text'],
        ],
        'Who you are (trust strip under the home page hero and the "Meet your planner" section)' => [
            'established_line' => ['Established line (true facts only, e.g. "Planning Britain journeys since 2012")', 'text'],
            'planner_name' => ['Planner name (the "Meet your planner" section appears only when name and bio are filled in)', 'text'],
            'planner_role' => ['Role / title (e.g. Founder and Britain specialist)', 'text'],
            'planner_bio' => ['Short bio (true facts only; blank line = new paragraph)', 'textarea'],
            'planner_photo' => ['Photo (portrait, 4:5 works best)', 'image'],
        ],
        'Memberships and protection (shown under the hero; leave unused slots blank)' => [
            'trust_mark_1_label' => ['Mark 1: name (e.g. ABTA Member, ATOL Protected, Fully Bonded)', 'text'],
            'trust_mark_1_logo' => ['Mark 1: logo (optional; the name shows if there is no logo)', 'image'],
            'trust_mark_1_url' => ['Mark 1: link to your membership page (optional)', 'text'],
            'trust_mark_2_label' => ['Mark 2: name', 'text'],
            'trust_mark_2_logo' => ['Mark 2: logo (optional)', 'image'],
            'trust_mark_2_url' => ['Mark 2: link (optional)', 'text'],
            'trust_mark_3_label' => ['Mark 3: name', 'text'],
            'trust_mark_3_logo' => ['Mark 3: logo (optional)', 'image'],
            'trust_mark_3_url' => ['Mark 3: link (optional)', 'text'],
            'trust_mark_4_label' => ['Mark 4: name', 'text'],
            'trust_mark_4_logo' => ['Mark 4: logo (optional)', 'image'],
            'trust_mark_4_url' => ['Mark 4: link (optional)', 'text'],
        ],
        'Review proof (shown under the hero; only enter ratings that are real and current)' => [
            'review_summary' => ['Summary (e.g. "Rated 4.9 from 120 Google reviews")', 'text'],
            'review_url' => ['Link to the reviews page (optional)', 'text'],
        ],
        'Quiz box (the heading above the quiz and the three reassurance lines under it; blank = the default wording)' => [
            'quiz_heading' => ['Heading above the quiz', 'text'],
            'quiz_review_line' => ['Review line under the heading (only claim what is true and current)', 'text'],
            'quiz_assure_1' => ['Reassurance 1', 'text'],
            'quiz_assure_2' => ['Reassurance 2', 'text'],
            'quiz_assure_3' => ['Reassurance 3', 'text'],
        ],
        'Response promise (shown under the quiz and on the thank-you page; only promise what you will do)' => [
            'response_promise' => ['Response promise (e.g. "A personal reply within 1 business day")', 'text'],
        ],
        'Tracking' => [
            'gtm_id' => ['Google Tag Manager ID (GTM-XXXXXXX). Leave blank to keep tracking OFF; add it when your Google Ads conversions are ready.', 'text'],
            'clarity_id' => ['Microsoft Clarity project ID (free heatmaps and session recordings; letters/numbers from clarity.microsoft.com). Leave blank for OFF.', 'text'],
            'google_ads_id' => ['Google Ads tag ID (AW-123456789) for conversion tracking WITHOUT Tag Manager. Leave blank if you use GTM, to avoid counting twice.', 'text'],
            'google_ads_conversion_label' => ['Google Ads conversion label (the part after the slash in "AW-123456789/AbC-D_efG"). Fires on the thank-you page.', 'text'],
            'meta_pixel_id' => ['Meta (Facebook/Instagram) Pixel ID, for remarketing and the Lead event on the thank-you page. Leave blank for OFF.', 'text'],
        ],
    ];

    public function edit()
    {
        return view('admin.trust', ['groups' => self::GROUPS, 'values' => Setting::everything()]);
    }

    public function update(Request $request, ImageStore $store)
    {
        $rules = [];
        foreach (self::GROUPS as $keys) {
            foreach ($keys as $key => [, $type]) {
                $rules[$key] = $type === 'image' ? ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'] : ['nullable', 'string', 'max:2000'];
            }
        }
        foreach (array_keys($rules) as $key) {
            if (str_ends_with($key, '_url')) {
                $rules[$key] = ['nullable', 'url:http,https', 'max:500'];
            }
        }
        $rules['email'] = ['nullable', 'email', 'max:190'];
        $rules['phone_tel'] = ['nullable', 'regex:/^\+?[0-9]{6,16}$/'];
        $rules['gtm_id'] = ['nullable', 'regex:/^GTM-[A-Z0-9]{4,10}$/'];
        $rules['clarity_id'] = ['nullable', 'regex:/^[a-z0-9]{6,20}$/'];
        $rules['google_ads_id'] = ['nullable', 'regex:/^AW-[0-9]{6,14}$/'];
        $rules['google_ads_conversion_label'] = ['nullable', 'regex:/^[A-Za-z0-9_-]{6,40}$/'];
        $rules['meta_pixel_id'] = ['nullable', 'regex:/^[0-9]{8,20}$/'];

        $request->validate($rules, [
            'gtm_id.regex' => 'GTM IDs look like GTM-ABC1234.',
            'clarity_id.regex' => 'The Clarity project ID is lowercase letters and numbers only (6 to 20 characters).',
            'google_ads_id.regex' => 'The Google Ads tag ID looks like AW-123456789.',
            'google_ads_conversion_label.regex' => 'Paste only the label, for example AbC-D_efG (without the AW id and slash).',
            'meta_pixel_id.regex' => 'The Meta Pixel ID is digits only.',
            'phone_tel.regex' => 'Use digits and an optional leading +, with no spaces (for example +18005550100).',
        ]);

        foreach (self::GROUPS as $keys) {
            foreach ($keys as $key => [, $type]) {
                if ($type === 'image') {
                    if ($request->boolean($key.'_remove')) {
                        Setting::put($key, null);
                    } elseif ($request->hasFile($key)) {
                        Setting::put($key, $store->save($request->file($key), null)['path']);
                    }
                } else {
                    Setting::put($key, trim(strip_tags((string) $request->input($key))));
                }
            }
        }

        return back()->with('status', 'Trust & tracking saved.');
    }
}
