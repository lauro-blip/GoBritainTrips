# Forms, consent and tracking

## One form, one endpoint
Every form is the Blade component `<x-enquiry-form>` and posts to `POST /enquiry` (`EnquiryController` → `EnquiryRequest` → `EnquiryService`). Forms: hero quiz (final step), header modal, package "Get a Quote", package "Ask Us a Question", Contact page. Landing pages reuse the quiz.

| `form_name` | Where |
|---|---|
| `hero_quiz` | home + tour type/destination landing pages |
| `header_modal` | "Start Your Adventure" pop-up (also tour-type "Get a Quote" / "Ask Us a Question"; the topic is pre-filled into Special request) |
| `package_quote`, `package_question` | package pages (send `package_id` + name) |
| `contact_page` | /contact |

Fields: first name*, last name*, email*, country code + phone* (stored as E.164), approximate travel date, second-quote-from-partner select, special request; modal/package/contact forms add time of year, group size, nights. Quiz answers are stored as JSON.

## Protections (all enforced server-side)
1. **reCAPTCHA v2 checkbox**, verified server-side in `RecaptchaVerifier`. Fails closed (no token, bad token, Google error or timeout = rejected). Multiple widgets per page via explicit rendering; script loads lazily on first interaction.
2. **Consent checkbox**, required and unticked by default, enforced in the browser (`required`) and by the server (`consent: accepted`). Exact wording lives in `config/gotour.php` with the legal company name from settings.
3. **Evidence stored per enquiry**: `consent_given`, `consent_text` (exact words shown, company name filled in), `terms_version`, `consented_at`, `ip_address`, `user_agent`, `page_url`.
4. CSRF token, honeypot field `website` (filled = silent fake success, nothing saved), per-IP rate limit (`gotour.rate_limit_per_minute`, default 5/min), input stripped of tags, inline errors, then redirect to `/thank-you`.
5. Accessible: real labels, `aria-invalid`/`aria-describedby`, focus moves to the first error, visible focus ring.

Without JavaScript the quiz collapses to the plain contact form; submission works as a normal POST (reCAPTCHA needs JavaScript, so a no-JS visitor is asked to enable it or email).

## Attribution capture
`CaptureTracking` middleware (every public GET):
- `gt_first` cookie: written once (first visit): UTM params, `gclid`, `gbraid`, `wbraid`, external referrer, landing URL.
- `gt_last` cookie: rewritten whenever a visit carries UTM params or a click ID.
Both last 30 days (`gotour.tracking_days`). They are saved on the enquiry (`tracking_first`, `tracking_last`) and shown in admin and the CSV export. If the first visit had no parameters, first touch is "direct/organic" and the campaign appears as latest touch. That is intentional.
Note: tracking cookies may need a cookie-consent banner depending on your audience (US/UK/EU). Decide with your legal adviser.

## Google Tag Manager
Admin > Site settings > GTM ID (`GTM-XXXXXXX`). The snippet (head + noscript) is output only when set.

**dataLayer events**
| Event | When | Payload |
|---|---|---|
| `enquiry_submit` | form submitted successfully (before redirect) | `form_name`, `package_name` |
| `generate_lead` | Thank You page, once per submission (flashed, not on refresh) | `form_name`, `package_name` |

### Attach the Google Ads conversion in GTM
1. Triggers > New > Custom Event > event name `generate_lead` (this fires on /thank-you and is the reliable conversion).
2. Tags > New > **Google Ads Conversion Tracking** with your Conversion ID and Label, trigger = the trigger above.
3. Add a **Conversion Linker** tag (All Pages) so `gclid` is stored.
4. Optional GA4: GA4 Event tag `generate_lead` on the same trigger; optionally use `enquiry_submit` for an engagement signal.
5. Preview in GTM, submit a test lead, check the tag fired once; publish.
Do not also count `enquiry_submit` as a Google Ads conversion or leads will be double counted.

## Staff notification
Each new enquiry queues an email (`NewEnquiryNotification`) to the addresses in Site settings (comma separated), with reply-to set to the enquirer. Locally mail goes to `storage/logs/laravel.log`.

## Testing
`tests/Feature/EnquiryTest.php` (consent, reCAPTCHA incl. fail-closed, evidence, honeypot, tracking), `GhlPayloadTest.php`, `AdminTest.php`, `SiteTest.php`. Run `php artisan test`.
