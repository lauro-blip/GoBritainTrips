# SEO and launch checklist

## Built in (verify, do not rebuild)
- [x] Server-rendered HTML on every page; one `<h1>`; semantic landmarks (`header`, `nav`, `main`, `footer`); a test asserts one H1 per public page.
- [x] Unique `<title>` and meta description per page, canonical URL, Open Graph + Twitter cards (editable per page/package/tour type/destination/blog post; defaults in Site settings).
- [x] JSON-LD: `TravelAgency` (site-wide), `BreadcrumbList`, `FAQPage` (home), `TouristTrip` (packages, with `Offer` only when a price is set), `Article` (blog).
- [x] `/sitemap.xml` generated from the database (excludes noindex pages, Thank You, admin). `/robots.txt` blocks `/admin`, `/thank-you`, `/enquiry` and lists the sitemap. Per-page **noindex** toggle (pages, packages, blog).
- [x] Images: WebP, `width`/`height` set (no layout shift), `srcset` variants, lazy-loaded below the fold, hero preloaded with the same srcset, alt text required on uploads.
- [x] Fonts self-hosted (Inter, Playfair Display via Fontsource, `font-display: swap`). Minimal JS (Alpine ~16KB gzip); reCAPTCHA loads only on first form interaction.
- [x] Google Ads landing best practice: message match via `/tours/*` and `/destinations/*` pages, one primary CTA (quiz/quote), tap-to-call number, trust badges above the fold, no distracting navigation.
- [x] Mobile first; no horizontal scroll at 360/768/1280 (checked in a real browser on all public pages); WCAG AA colour contrast; `prefers-reduced-motion` respected.

## Before launch: you must do
- [ ] Work through `CONTENT_TO_CONFIRM.md` (phone, address, claims copied from the live site, errors on the live site, legal pages, reviews) and confirm the image licences in `IMAGE_CREDITS.md`.
- [ ] Real **logo** and **favicon** uploaded (Site settings); real package photos where possible.
- [ ] Production `.env`: `APP_ENV=production`, `APP_DEBUG=false`, real `APP_URL` (https), real reCAPTCHA keys, mail, GHL, strong admin password; blank `ADMIN_SEED_PASSWORD` after first login.
- [ ] Legal pages reviewed by a qualified professional; consent text approved.
- [ ] GTM ID set; Google Ads conversion attached to the `generate_lead` event; test lead fires once (see FORMS_AND_TRACKING.md).
- [ ] Submit a real enquiry from a phone: saved in admin, staff email arrives, GHL contact created with UTM fields.
- [ ] `https://gobritaintrips.com/robots.txt` and `/sitemap.xml` load; submit the sitemap in Google Search Console; verify the domain.
- [ ] Check `view-source:` of home, one package, one tour page: title, description, canonical, one H1, JSON-LD present, no `noindex` on pages that should rank.
- [ ] Validate structured data: https://search.google.com/test/rich-results (home FAQ, a package).
- [ ] Run Lighthouse (mobile) on home, a package and /contact on the **live** site. Targets: 90+ performance, accessibility, best practices, SEO. Gzip and long cache headers come from `public/.htaccess` (needs `mod_deflate`, `mod_expires`).
- [ ] Redirect `http` to `https` and (optionally) `www` to the bare domain at the host.
- [ ] 301 redirects for the old WordPress URLs are built in (`/package/x`, `/about-us`, `/contact-us`, `/terms-conditions`, `/destinations/england|wales`); the inner pages keep the live addresses (`/england/london`...). Check any other old URL worth keeping.
- [ ] Decide whether the old WordPress site at the same domain is being replaced; set up 301 redirects for any URLs worth keeping. (The live site currently uses several brand names: "Go English Tours", "Go Britain Tours": use one.)
- [ ] Cookie/consent banner decision for tracking cookies (UK/EU visitors).

## Measured during the build (local, mobile emulation, production caches, Apache with gzip and OPcache)
Performance / accessibility / best practices / SEO: **Home 92 / 100 / 100 / 100** (3 consecutive runs), Package page 94 / 100 / 100 / 100, Packages list 92 / 98 / 100 / 100, Contact 97 / 100 / 100 / 100, About 96 / 100 / 100 / 100, FAQs 96 / 100 / 100 / 100. Lighthouse results vary a few points run to run on a loaded PC (one home run dipped to 85). These were local runs: re-measure on the live host. Below-the-fold sections use `content-visibility: auto`; a delegated click handler replaces per-button Alpine components.

## Measured on the staging host (Hostinger temp domain, Lighthouse 12, mobile, 2026-11-25)
First run on a quiet machine, performance / accessibility / best practices / SEO: Home 98/100/100/92, `/england/london` 99/100/100/92, `/england` 99/100/100/92, `/signature-locations/london` 99/96/100/92, `/vacations-experiences` 98/97/100/92, `/by-traveler/couples` 98/96/100/92, `/destinations` 99/96/100/92 (LCP about 2.0-2.2 s, TBT 30-60 ms, CLS 0). The SEO 92 was the "Learn More" links in the About mega menu and the accessibility dips were contrast/alt/target-size items; all were fixed afterwards (accessibility 100 and SEO 100 on every page re-tested except `/destinations`, whose footer target-size item was fixed after that run). Later performance runs on the same PC varied from 60 to 99 because the machine was busy (the same Alpine script measured 268 ms and 1,900 ms in two runs, and with CPU throttling off Home scored 95-96 and the inner pages 94-97). Re-measure on the live host before launch.
