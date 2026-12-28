{{-- Tracking IDs from Admin > Trust & tracking. NOTHING loads from here: app.js injects each tag only after the visitor accepts the matching cookie category (see the cookie banner). Blank or [CONFIRM = off. --}}
@if(app()->environment(config('gotour.tracking_envs')))
<script>window.gbtTracking = @js(array_filter([
    'gtm' => setting('gtm_id') ?: config('gotour.gtm_id'),
    'ads' => setting('google_ads_id'),
    'pixel' => setting('meta_pixel_id'),
    'clarity' => setting('clarity_id'),
]));</script>
@endif
