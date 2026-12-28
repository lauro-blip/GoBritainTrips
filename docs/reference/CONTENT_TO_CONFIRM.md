# Content to confirm before launch

The site now mirrors **gobritaintrips.com**: text, packages, prices, images and claims were copied from it at your request. Copying is not verifying: items below are things on the live site that look wrong, unverified, or placeholder. Edit in **admin** unless noted.

## Look wrong on the live site (copied as-is, please fix)
| Item | What the live site shows | Where to edit |
|---|---|---|
| Phone | Two different placeholder numbers (`+44 (0) 000 000 0000`, `1 444-444-4444`). The site shows `[CONFIRM: phone]` and hides tap-to-call until you set a real one. | Site settings |
| Address | "Mullingar, Co. Westmeath, N91 N6CW" (Ireland) on a UK/Wales brand. | Site settings |
| Brand name | "Go English Tours", "Go Britain Tours", "GBT", "Britain Trips". This build uses "Go Britain Trips" (the live headings "Why Choose Britain Trips" were kept). | Site settings / Pages |
| London "Signature experience" | "Windermere Private Cruise" (Windermere is in the Lake District). | Home blocks |
| "Why choose us" cards | The 4th card repeats the 1st title ("Local UK expertise"); two cards both say "4 Nations Covered" although only England and Wales are sold. | Pages > Home |
| Hero text | Mentions "the wild beauty of the Highlands" (Scotland). Testimonial 2 is about Edinburgh. | Pages > Home / Testimonials |
| Destination tiles | Live site shows the same filler line ("Royal Crescent • Roman Baths • Abb") on both; replaced with real highlights taken from the live site's own menu. | Destinations |
| Package prices | Package "Castles, Cliffs & Countryside: Kent Self-Drive" shows a price ($2,998) higher than its "from" figure (2,699): the struck-through price is hidden for it. | Packages |
| Typos fixed | "Plany My Journey" → "Plan My Journey"; "Ready For You Own" → "Ready For Your Own". | n/a |
| Stray item | The live listing includes "10 Days Refined Portugal": **not imported** (off-brand). | n/a |

## Claims copied from the live site: verify they are true and provable
- Google rating **4.9/5** (setting `rating_score`) shown in the hero, testimonials and page banners.
- Stats: **214+ travelers hosted from 31 countries, 149 places visited, 12 years of experience, 24/7 support, 100+ journeys, 4 nations, 24h quote turnaround**.
- "People going" numbers on packages (e.g. 166) and the Experiences "5.0 reviews" and journey counts.
- Struck-through "From" prices (the higher "was" price) next to the current price: advertising rules require genuine former prices.
- Testimonials: "Hannah & Tom" and three others ("3 days ago", "5 days ago", "7 days ago" were copied as the label). Confirm they are real, permissioned reviews and replace relative dates with real ones.
- "Free. No Obligation", "Your Data Stays Private", "Support All The Way" trust badges.
- Partner logos (Go Italia, Go Asian, Go Irish, Go Scottish, Go Iceland, Go Euro Golf, Go Rail Travel, Stagit.ie): confirm you are permitted to display them.

## Placeholders still in the site
- Tour type descriptions and destination copy `[CONFIRM: ...]`, About page body, FAQ answers marked `[CONFIRM]`. (The live site's FAQ and Terms pages are **Lorem ipsum**, so real starter text was written instead.)
- Tour types: the live site has no Self Drive/Coach imagery and no Coach packages; Coach Tours has none listed.
- Package itineraries were copied from each live package page. The live pages' "Highlights", "Overnights", "Package includes" and "Map" tabs were empty, so inclusions/exclusions are blank: add them.
- Quiz: "Both" option added to step 1. Scotland / Northern Ireland pages from the live site were **not** built (England and Wales only).
- Inner pages (cities, signature locations, by traveler, travel styles, hubs) were copied from the live site, so they carry its wording and errors: the Nature & Countryside page mentions "misty lochs" (Scotland); the "4 Nations Covered" and duplicate "Local UK expertise" cards repeat on every inner page; Hadrian's Wall, the Lake District, York and several cities have no packages on the live site (the page shows a quote prompt); the live package lists on city pages are generic (the same England journeys), not city-specific. **Meet Our Team** is placeholder text on the live site ("Lorem Ipsum"), so ours says `[CONFIRM: team members...]`. The live "Testimonials" menu card has no image and Cambridge has no page on the live site (its menu link is a dead `#`). Typo "Plany My Journey" fixed.

## Legal (starter templates only: not legal advice)
- Terms, Privacy and Cookie Policy now carry GDPR, US-state and SMS wording (see `PRIVACY_COMPLIANCE.md`). Every `[CONFIRM]` left in them (company details, retention, processors and transfer safeguards, cancellation terms, governing law) needs the owner's answer and a solicitor's review.
- Terms and Conditions and Privacy Policy are **starter templates** with `[CONFIRM]` gaps. Have a qualified professional review them.
- The SMS consent wording was supplied by you. Confirm with your adviser that it meets the rules for your sending platform and target countries (e.g. US A2P 10DLC/TCPA).
- Cookie / tracking-consent banner: not included.

## Technical
- GTM ID, Google Ads conversion (GTM), production reCAPTCHA keys, GHL token + location ID, SMTP mail settings, `ADMIN_SEED_PASSWORD` (change after first login).
- Local `.env` uses Google's public test reCAPTCHA keys; they must not be used in production.
- Image licences (see `IMAGE_CREDITS.md`).
