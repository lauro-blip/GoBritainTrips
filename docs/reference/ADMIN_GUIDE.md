# Admin guide (plain English)

Log in at **/admin** (for example https://gobritaintrips.com/admin) with your **email or username** and password. Five wrong attempts in a minute locks that login for a minute. Change your password under **Users & roles**.

The menu on the left has everything. Changes go live immediately.

## Security and visitor numbers
- **Security** (Admin only): set how many idle minutes before automatic sign-out, and turn on *Sign in with Google* by pasting a Google Cloud OAuth client ID and secret (redirect URI is shown on the screen). Only people who already have a user here, with the same verified Google email, can use it. Passwords keep working.
- **Dashboard > Website visitors**: unique visitors, page views, top pages and the last six months, counted without cookies. Bots and visitors who send Do Not Track or Global Privacy Control are not counted, so the numbers are lower than Google Analytics.

## Enquiries (your inbox)
Every form submission lands here. Click a name to open it.
- **Status**: New, Contacted, Quoted, Won, Lost. Change it and press Save.
- **Notes**: private notes for your team.
- **What they asked**: contact details, trip details, and the quiz answers.
- **Consent record**: proof they ticked the box, with the exact words shown, the time, IP address and page. Keep it: it protects you in a dispute.
- **Tracking**: which ad or source brought them (UTM source, campaign, Google click ID), first visit and latest visit.
- **GoHighLevel**: shows whether the contact reached your CRM. If it says *failed*, press **Retry sync**.
- Use the filters (search, status, form, dates, source) and **Export CSV** for spreadsheets.

## Packages
Add or edit trips. Fill in the title, tour type, destination, nights, and a "from" price (leave the price empty to show "Request a quote").
- **Description** is rich text. **Highlights, inclusions and exclusions**: one per line. **Itinerary**: one day per line as `Day 1 | What happens`. **FAQs**: `Question | Answer` per line.
- **Main image**: upload JPG/PNG/WebP (up to 8MB). It is resized and turned into WebP automatically. **Alt text is required**: describe the picture ("Stone cottages in a Cotswold village").
- **Gallery images** appear on a saved package: add, reorder with the arrows, edit alt text, remove.
- **Published** controls whether it is on the site. **Featured** shows it on the home page. **Sample data** marks placeholders. Untick it for real packages.
- **Price** and the optional struck-through **From** price (shown only when higher), the **People going** number, and the **Route line** appear on the package card and page. Packages are shown 6 per page on the home page, 12 per page on the Packages page.
- **Duplicate** copies a package (as unpublished) so you can adapt it. Use the arrows on the list to change the order.
- **SEO title / meta description** control how it looks in Google. About 55 and 155 characters.

## Home blocks
The repeating blocks on the home page, grouped by section: **Featured places** (the six places with map, grid reference, details and photos), **Experiences** (cards with journeys/season/reviews), **Gallery** ("Beyond the postcard"), **Story stats** (the four numbers) and **Partner logos**. Pick the section, fill in the fields that section uses (the form explains them), and use the arrows to reorder within a section. Only publish numbers you can back up. The headings and paragraphs around these blocks are edited under **Pages > Home**.

## Inner pages
The country, city, signature-location, by-traveler and travel-style pages and their hubs (England, Wales, Vacations & Experiences, By Traveler, Travel Styles, Meet Our Team). Each row is one page: heading and intro, hero photo (alt text required), an optional photo + text block, the list of packages shown (one package slug per line, see the Packages list) and, on hub pages, groups of cards. The two JSON boxes (photo + text block, hub card groups) are for advanced edits: leave them alone unless you know the format, and an invalid entry is refused. The *Name* and *Menu sub line* feed the header mega menus. Untick Active to hide a page; tick noindex to keep it out of Google.

## Tour types and Destinations
These lists feed the menu, home page cards, the Packages filters and landing pages (`/tours/self-drive`, `/destinations/wales`). Untick **Active** to hide one.

## Quiz
The "Start your adventure" card on the home page. Add, rename, reorder, switch off or delete steps and answers, and choose icons. *Tiles* move on when clicked; *Dropdown* uses a Next button. Each answer is saved with the enquiry and sent to GoHighLevel. After adding a new step ask your developer to run `php artisan ghl:setup` so GoHighLevel gets a field for it.

## Pages
Edit the home page wording, and the About, Contact, Terms and Privacy pages. In Terms and Privacy type `{company}` where the company name should appear. **These legal pages are starter templates: have a qualified professional review them before launch.** Tick **noindex** to hide a page from Google.

## Testimonials and FAQs
Add real reviews only, with permission, and untick "Placeholder". FAQs also feed Google's FAQ rich results.

## Blog
Travel guides for SEO. Set a publish date and tick Published.

## Media
Upload images and copy their web address.

## Site settings
- **Legal company name**: appears in the consent wording on every form. Get this right.
- Phone, tap-to-call number (digits with +, e.g. +441234567890), email, address, hours.
- **Staff notification emails**: who gets an email for each enquiry (comma separated).
- **Google Tag Manager ID** (GTM-XXXXXXX): tracking only runs when this is filled in.
- **reCAPTCHA keys**: leave blank to keep the current ones.
- Logo, favicon and the default sharing image.
- GoHighLevel shows ON or OFF. The token itself is never entered here (see GHL_INTEGRATION.md).

## Users & roles
Add people with an email, an optional username (to sign in with instead of the email), a role and a password (at least 10 characters).

| Role | Can do |
|---|---|
| Admin | Everything, including settings, integrations, design and users |
| Editor | Website content only: pages, home blocks, inner pages, menus, media, tours, quiz, blog, testimonials, FAQs |
| Sales | Dashboard and enquiries: change status, add notes, retry GHL/Sheet sync, export CSV (no delete) |
| Viewer | Dashboard and enquiries, read-only |

You cannot delete yourself, and the last Admin can be neither deleted nor demoted. On a server without a browser session, create or reset an account with `php artisan admin:create someone@example.com --name="Name" --username="user" --role=admin` (it asks for the password).

## Things that are not in the admin
The GoHighLevel token, database details and mail settings live in the server's `.env` file and are changed by a developer.


## Menus, Design, Trust & tracking, GoHighLevel, Google Sheet
- **Menus**: rename, reorder or hide the header items, add your own links, change the top bar button, and arrange the footer columns, bottom links and copyright line. "Reset" brings back the original.
- **Design**: pick a palette or set each colour, choose fonts and the button shape. "Readability" turns red when text would be hard to read. "Preview on the site" shows it only to you until you press Save.
- **Trust & tracking**: phone, email, memberships, review summary, response promise and the tracking IDs (Tag Manager, Google Ads, Meta Pixel, Clarity). Leave a field blank to keep it off the site.
- **GoHighLevel**: paste the token and Location ID, press Test connection, then Create missing fields (once).
- **Google Sheet**: follow `GOOGLE_SHEET.md`, paste the web app URL and secret, press Send a test row.
