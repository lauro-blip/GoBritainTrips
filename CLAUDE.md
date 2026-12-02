# CLAUDE.md: Go Britain Trips

Google Ads landing site for the GoTour brand **Go Britain Trips** (England and Wales; Self Drive, Chauffeur Driven, Coach Tours; USD; US travellers). It must load fast, rank, convert on mobile and never lose a lead.
**Update this file whenever you change anything it describes.**

## Stack
Laravel 12 (PHP 8.2+), server-rendered Blade (no SPA), Tailwind v4 + Vite, Alpine.js (small), MySQL (SQLite only in tests), custom Blade admin at `/admin`. No Filament / WordPress / page builders.

## Run on XAMPP (details: docs/reference/LOCAL_XAMPP.md)
```
composer install && npm install && copy .env.example .env && php artisan key:generate
php artisan migrate --seed && php artisan storage:link && npm run build
php artisan serve        # http://127.0.0.1:8000   (npm run dev for live editing)
```
Local DB `gobritaintrips`, user `root`, empty password. Admin login comes from `ADMIN_SEED_EMAIL` / `ADMIN_SEED_PASSWORD` in `.env`.

## Folder map
- `app/Http/Controllers/` public controllers; `Admin/` admin (`DashboardController` = the goaustriatours/dreamtripsireland dashboard: 7/30/90-day switcher, KPIs vs previous period, per-day chart, source/campaign/form/package breakdowns, site-health checklist; `CrudController` is a generic field-driven CRUD base for packages, tour types, destinations, FAQs, testimonials, blog).
- `app/Services/EnquiryService.php` the ONLY place enquiries are created. `RecaptchaVerifier`, `ImageProcessor` / `ImageStore` (GD to WebP), `Ghl/` (CRM).
- `app/Http/Requests/EnquiryRequest.php` validation for every form. `app/Http/Middleware/CaptureTracking.php` first/last touch cookies.
- `app/helpers.php` `setting()`, `company_name()`, `consent_text()`, `picture_info()`, `asset_img()`.
- `config/gotour.php` **consent text, terms version, tracking params, rate limit, GHL + reCAPTCHA config, dial codes.**
- `resources/css/app.css` ALL design tokens (`@theme`). `resources/js/app.js` quiz + form + lazy reCAPTCHA; `admin.js` Trix.
- `resources/views/components/` `enquiry-form`, `quiz-card`, `field`, `picture`, `button`, `icon`, `section-heading`, `faq-item`, `package-card`.
- `database/seeders/` all content. `tests/Feature/` enquiry, admin, site, GHL payload tests.
- `docs/reference/` the other docs (see list below).

## Business rules that are NOT obvious from the code
1. **Consent text** is fixed in `config/gotour.php` (`consent_text`), with the legal company name from settings. Every form shows it; the exact text shown is stored on each enquiry with timestamp, terms version, IP, user agent, page URL. Do not reword it. Bump `terms_version` if wording/legal pages change materially.
2. **Every form** uses `<x-enquiry-form>` and posts to `POST /enquiry` (one controller/service). Required to submit: ticked consent AND a passed reCAPTCHA v2 (server-verified, **fails closed** incl. when Google is unreachable). Honeypot field `website`: if filled, a fake success is returned and nothing is stored. Rate limit per IP in config.
3. **reCAPTCHA** loads lazily (on first focus/visibility of a form) with explicit rendering, so many widgets can share a page. Keys: admin setting overrides `.env`. Local `.env` uses Google's public TEST keys.
4. **Quiz** steps/options live in `quiz_steps` / `quiz_options` (admin editable). Answers are saved as JSON `{stepKey: {value,label}}`. Without JS only the plain form shows (`html:not(.js) .quiz-steps` hidden). Step `key` is also the GHL field name suffix. The tile icons are the `quiz-*` illustrations in `components/icon.blade.php` (48x48, black), mapped from the option icon name in `quiz-card.blade.php`; the destination step has only England and Wales (migration `2026_12_03_000001` removed "Both"). Quiz UX: NO progress bar or step text (removed on request); the card copies the live site: navy header band (rating pill with decorative initials + "Your Britain Trip, In 30 Seconds"), round flag tiles, and three reassurance lines at the bottom of the card (defaults in `quiz-card.blade.php`, title and lines editable in Trust & tracking > Quiz box; the home hero no longer repeats them); a short pause so the picked tile registers, a saved position (`sessionStorage` `gbt_quiz`, cleared after a sent enquiry; "Start again" link), the optional extras (travel date, second quote, special request) folded into "Add more details (optional)" on the final step, and dataLayer events `quiz_start`, `quiz_step` (step, key, answer label) and `quiz_complete` for funnel reporting in GTM/Ads.
5. **Tracking**: `gt_first` (once) and `gt_last` (when UTM/click IDs present) cookies, 30 days. Stored on the enquiry as `tracking_first` / `tracking_last` and sent to GHL as `... First` / `... Last` custom fields. First-touch fields are never overwritten for a returning contact.
6. **GHL is OFF** whenever the token or Location ID is empty (checked in `GhlClient::enabled()`). They are set in admin > GoHighLevel (token stored ENCRYPTED in `site_settings`, never shown again) and override `GHL_API_TOKEN` / `GHL_LOCATION_ID` in `.env`; that screen also has Test connection and Create missing fields (= `ghl:setup`). **Google Sheet log**: every enquiry is also POSTed to an Apps Script web app (one tab per form, `SheetRow`/`SheetsClient`/`SyncEnquiryToSheet`, status in `enquiries.sheet_status`); URL + secret (stored encrypted) are set in admin > Google Sheet, setup in `docs/reference/GOOGLE_SHEET.md`; OFF when blank, never blocks an enquiry; `php artisan sheets:sync` back-fills. Sync is a queued job, never blocks the enquiry; status/ID stored on the enquiry; retry from admin. Field names are defined ONLY in `Ghl/GhlFields.php` and matched by exact name in GHL.
   **Phone**: the country select (config `gotour.dial_codes`: Australia, Canada, US Virgin Islands, United States; value = ISO code) writes its dial code into the number field (`dialChange`/`phoneTyped` in `app.js`); `App\Support\PhoneNumber` validates the whole number server-side (length, area code, toll-free, fictional 555-01xx, repeated digits/runs) and `EnquiryService` stores dial / national / E.164 from it. Add rules there before adding a country. The popup (`enquiry-modal`) passes `compact` to `<x-enquiry-form>`: labels hidden (sr-only), placeholders instead.
7. **Tests must never reach live services**: `phpunit.xml` force-blanks GHL values and sets fake reCAPTCHA keys; HTTP is faked.
8. **Look and content mirror gobritaintrips.com** (the owner's live site): home page sections, package data (28 packages in `database/seeders/data/packages.json`), claims, testimonials and images were copied at the owner's request. Copied is not verified: see `docs/reference/CONTENT_TO_CONFIRM.md`. Unknown facts are still `[CONFIRM: ...]`; never invent new ones.
9. **Images**: seeded images in `public/img` (`gbt-*` copied from the live site, inner-page images are `ip-*` (also copied from the live site, converted by `php artisan images:import`), three Pexels tour-type photos; credits and the licence caveat in `IMAGE_CREDITS.md`). Convention: `name.webp` + `name-{400,600,800,1000}.webp`; uploads in `storage/app/public/uploads`. Alt text is mandatory for uploaded images.
11. **Enquiry buttons** are plain `<button data-enquiry data-topic="..." data-package="ID">` handled by ONE delegated listener in `app.js` (no Alpine per button: it keeps TBT low). The modal form then sends `package_id` and `form_name=package_quote`.
13. **Inner pages** (England/Wales country pages, 32 city pages, signature locations, by-traveler, travel styles, their hubs, Meet Our Team) are rows in `content_pages` (admin > Inner pages), rendered by ONE controller/view (`ContentPageController`, `pages/content.blade.php`) at the live-site URLs (`/england/london`, `/signature-locations/stonehenge`, `/by-traveler/couples`, `/travel-styles/history-buffs`). Seeded from `database/seeders/data/content_pages.json` (a crawl of the live site) by `ContentPagesSeeder`, which never overwrites existing rows. Packages per page = pivot `content_page_package`. The header mega menus (Destinations, Vacations & Experiences, Travel Styles, About Us) read these rows. Old WordPress URLs (`/package/x`, `/about-us`, `/destinations/england`...) 301 to the new ones.
12. **Home page blocks** (featured places, experiences, gallery, story stats, partner logos) live in `home_items` (admin > Home blocks); section headings/text are `pages.content` JSON (admin > Pages > Home). Packages on the home page are paginated 6 per page (`?page=N`, canonical stays `/`). Pagination (home and /packages) loads by AJAX: the list is `partials/package-list` inside `[data-ajax-list]`; controllers return just that partial for `X-Requested-With` requests (no-store + `Vary`), `app.js` swaps it and uses pushState/popstate; plain links work without JS.
10. `thank-you` is noindex and fires dataLayer `generate_lead` once (flashed session event). Form JS pushes `enquiry_submit`.

## Conventions
Server-rendered Blade, one `<h1>` per page, SEO data via `App\Support\Seo` passed as `$seo`. Colours/fonts only via Tailwind tokens, never hard-coded. Keep JS small. Admin: plain Tailwind forms, no JS frameworks; its look copies the goaustriatours.com admin (collapsible sidebar in `layouts/admin.blade.php`, admin-only styles scoped under `body.admin-ui` in `app.css`, status pills `.pill-{status}`). Write a feature test for any new form/rule.

## Admin screens (same set as goaustriatours.com / dreamtripsireland)
Sidebar: Overview (Dashboard, Enquiries), Website (Pages, Home blocks, Inner pages, **Menus**, **Design**, Media), Tours, Stories, Settings (Site settings, **Trust & tracking**, **GoHighLevel**, **Google Sheet**, Admin users).
- **Menus** (`App\Support\Menus`, settings `menu_header` / `menu_footer` as JSON, cleaned on save and read): header items (rename / reorder / hide / custom links), top bar button, footer columns (incl. custom link columns), bottom links, copyright. Empty setting = the original site. Mega-menu CONTENT still comes from Inner pages.
- **Design** (`App\Support\Design`, settings `design_*`): colours, heading/body font, button shape; `Design::css()` outputs a `:root { --color-... }` override ONLY for values that differ from the defaults (layout `app.blade.php`), so Tailwind utilities pick it up. Defaults in `Design::DEFAULTS` must match `@theme` in `app.css`. Unsaved preview lives in the admin's session. Preset palettes are contrast-checked by a test.
- **Trust & tracking** (`TrustController`): phone, tap-to-call number, email, established line, planner, trust marks, review summary, response promise, GTM / Google Ads / Meta Pixel / Clarity IDs. Blank or `[CONFIRM` = not shown. Phone/email/GTM are NOT in Site settings any more (saving that form must not wipe them).
- **Blade gotcha**: do not mix inline `@php(...)` with a later `@php ... @endphp` block in the same file: Blade treats everything between them as one PHP block and the view fails to compile.

## Mobile (below `md`, 768px)
Follows the mobile view of gobritaintrips.com, except the hero (which shows only the H1 + quiz so the quiz is above the fold). Top bar hidden; `partials/mobile-bar` is a sticky call + quote bar (call icon only if `phone_tel` is set; footer has `pb-20` to clear it). Package cards stack in one column as a horizontal card (tall photo left; right: DAYS · NIGHTS, title, divider, price + DETAILS, full-width quote button; summary hidden). Every other box row (destinations, tour types, featured places, experiences, why us, how it works, gallery) is a `.m-carousel` (app.css): first slide on the page gutter, the next one peeking in on the right, a thin progress bar added by `app.js`; a normal grid from `md`. Featured places show every place as a slide on phones (the tab list is `max-md:hidden`). `.m-carousel` must stay `position: relative`, or absolutely positioned slide backgrounds escape the scroller and widen the whole page.

## Gotchas
- **Performance**: XAMPP ships with OPcache OFF (`;zend_extension=opcache` in php.ini): enable it for realistic speed (TTFB ~1.3s to ~0.5s). Use `CACHE_STORE=file` (not `database`: every `<x-picture>` reads the cache). Below-the-fold sections use `.cv-auto` (content-visibility); skip it on sections whose contrast Lighthouse mis-measures. Keep `picture_info()` caching RELATIVE paths only.
- **Fonts** (Inter body, Playfair Display headings, same as goaustriatours.com) are self-hosted in `public/fonts` with `@font-face` in `app.css`. Do NOT import Fontsource CSS: on Windows Vite builds broken `C:/...` font URLs and silently ships no font files.
- Eloquent: don't name a model method the same as an attribute (e.g. `HomeItem::forGroup`, not `group`).
- Tailwind v4: you cannot `@apply` a custom class; use utilities.
- `public/robots.txt` must not exist (the route serves it). Don't re-add Laravel's default.
- Editing seeders does not change an existing DB (they never overwrite admin edits): edit in admin or `migrate:fresh --seed` locally.
- `php artisan config:cache` freezes `.env`; run `php artisan optimize:clear` before running tests locally.
- Windows/XAMPP: the Bash tool mangles heredocs with `$`; prefer file tools.

## Docs (docs/reference/)
LOCAL_XAMPP, DEPLOYMENT, ADMIN_GUIDE, FORMS_AND_TRACKING, GHL_INTEGRATION, GOOGLE_SHEET, SEO_CHECKLIST, IMAGE_CREDITS, CONTENT_TO_CONFIRM, DESIGN_SYSTEM.
