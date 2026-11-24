# Content to confirm before launch

Nothing here has been invented: each item is either a clearly marked placeholder in the site (`[CONFIRM: ...]`, `[SAMPLE]`, `[PLACEHOLDER]`) or a fact copied from the live site that needs checking. Edit in **admin** unless noted.

## Business facts
| Item | Current value | Where to edit |
|---|---|---|
| Phone number | `[CONFIRM: phone]` (tap-to-call is hidden until `phone_tel` is set; the live site shows two different placeholder-looking numbers) | Site settings |
| Legal company name | "Go Britain Trips" (as you stated; used in consent text + legal pages) | Site settings |
| Address | "Mullingar, Co. Westmeath, N91 N6CW" (copied from the live site; it is in Ireland: confirm it is right for a UK-focused brand and for the legal pages) | Site settings |
| Opening hours | "Mon–Fri, 9am–6pm UK" (live site) | Site settings |
| Email | info@gobritaintrips.com (live site) | Site settings |
| Staff notification emails | info@gobritaintrips.com | Site settings |
| Brand name | Live site is inconsistent ("Go English Tours", "Go Britain Tours", "GBT"); this build uses "Go Britain Trips" | Site settings |
| Logo + favicon | Text wordmark; logo file to be supplied | Site settings |
| Social links | empty | Site settings |

## Claims and trust signals (nothing unverified is shown)
- Hero badge 1 "Best Price Guarantee **[CONFIRM]**": confirm you can honour a price guarantee, or change it.
- Hero badge 3 `[CONFIRM: reviews badge]`: add a real, verifiable review claim or remove.
- "Free, no-obligation quotes **[CONFIRM]**" on the home page.
- Not used (live-site figures you may reuse only once verified): "4.9/5 traveller rating", "100+ journeys", "214+ travellers from 31 countries", package review counts ("133 reviews" etc.), "24h quote turnaround".
- Testimonials: three `[PLACEHOLDER REVIEW]` entries. Replace with real, permissioned reviews (Testimonials).
- Enquiry pop-up heading is "Fill out this form and get your free quote" (no "save up to X%" because X is unknown).

## Copy to write
- Home page wording (reasonable drafts, review all) (Pages > Home).
- About page body `[CONFIRM: ...]` (Pages > About). Do not add statistics or awards until verified.
- Tour type descriptions `[CONFIRM: describe how ... trips work]`, destination descriptions `[CONFIRM: ...]`.
- FAQ answers marked `[CONFIRM: ...]`: customisation, booking window/deposit, inclusions, flights (FAQs).
- Quiz: "Both" option added to step 1 (England / Wales / Both); Scotland and Northern Ireland are not offered.

## Packages
Six `[SAMPLE]` packages (two per tour type), **no prices** (cards show "Request a quote"), placeholder itineraries, using generic photos. Replace with your real package list (names, nights, "from" price, itinerary, inclusions), untick "Sample data". The live site's packages (e.g. "From Stonehenge to St Ives: A 7-Day Chauffeur Journey" and Wales chauffeur trips) and prices were **not** imported because you chose to supply the list.

## Legal (starter templates only: not legal advice)
- Terms and Conditions and Privacy Policy are **starter templates** with `[CONFIRM]` gaps (company registration, cancellation terms, liability, governing law, data retention, processors, cookies, rights). Have a qualified professional review them.
- The SMS consent wording was supplied by you. Confirm with your adviser that it meets the rules for your sending platform and target countries (e.g. US A2P 10DLC/TCPA).
- Cookie / tracking-consent banner: not included.

## Technical
- GTM ID, Google Ads conversion (GTM), production reCAPTCHA keys, GHL token + location ID, SMTP mail settings, `ADMIN_SEED_PASSWORD` (change after first login).
- Local `.env` uses Google's public test reCAPTCHA keys; they must not be used in production.
- Country dial-code list (23 common countries) in `config/gotour.php`: extend if needed.
- Image photographer names for the two Castle Combe photos (see IMAGE_CREDITS.md).
