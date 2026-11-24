# GoHighLevel (GHL) integration

> **Status:** written against the GHL API v2 documentation and covered by payload unit tests, but **not yet exercised against a live GHL account** (no token was available during the build). Run `php artisan ghl:test` first, and test one enquiry end to end before sending ad traffic.

## What it does
After an enquiry is saved, a queued job (`SyncEnquiryToGhl`) upserts the contact in GHL by email via `https://services.leadconnectorhq.com` (header `Version: 2021-07-28`), sets custom fields, and adds tags. It **never blocks or fails the enquiry**. Sync status (`disabled | pending | synced | failed`), the GHL contact ID and any error are stored on the enquiry; staff can **Retry sync** in admin. Retries: 5 tries with backoff 30s, 2m, 5m, 15m. Errors are logged with the token scrubbed.

**It is OFF whenever `GHL_API_TOKEN` or `GHL_LOCATION_ID` is empty.** Both live only in `.env` (never in code, git or admin).

## 1. Create the Private Integration Token (PIT)
In GHL, open the **sub-account** you want leads in:
1. **Settings > Private Integrations > Create new integration** (enable Private Integrations under Labs/Settings if you do not see it).
2. Name it "Go Britain Trips website". Tick these **scopes**:
   - `contacts.readonly`
   - `contacts.write`
   - `locations/customFields.readonly`
   - `locations/customFields.write`
   - `locations.readonly` (used by `ghl:test` to confirm the location)
3. Create it and copy the token (shown once).
4. The **Location ID** is the sub-account ID: Settings > Business Profile (or the ID in the sub-account URL).
5. Put both in `.env`:
```
GHL_API_TOKEN=pit-xxxxxxxx
GHL_LOCATION_ID=xxxxxxxxxxxx
```
(then `php artisan config:clear` locally, or `config:cache` again in production).

## 2. Create the custom fields
```
php artisan ghl:setup
```
Lists existing contact custom fields, skips any that exist (matched by **exact name**), creates the rest, prints what it created. Safe to re-run. Re-run after adding quiz steps (one field per step). Field IDs are cached for an hour.

`php artisan ghl:test` checks the token and location, upserts a clearly labelled test contact ("ZZ TEST Do Not Contact") and deletes it again (use `--keep` to leave it).

## 3. Fields written (names are defined ONLY in `app/Services/Ghl/GhlFields.php`)
**Contact**: first name, last name, email, phone (E.164), source "Go Britain Trips website".
**Tags**: brand name, `website enquiry`, form name, package name (if any), `source: <utm_source>` (if any).

**Custom fields**
- Preferred Travel Date, Second Quote Preference, Special Request, Package, Form Name
- Quiz - Destination, Quiz - Time Of Year, Quiz - Travel Style, Quiz - Group Size, Quiz - Nights, Quiz - Flights Booked, Quiz - Budget, Quiz - Likelihood (one per active quiz step: `Quiz - <Step Key Headline>`), and **Quiz - All Answers** (full text)
- Consent Given (Yes), Consent Timestamp, Consent Text Version
- **Tracking, sent from EVERY form** (hero quiz, modal, package quote/question, contact), as First and Last pairs:
  `UTM Source|Medium|Campaign|Term|Content`, `GCLID`, `GBRAID`, `WBRAID`, `Referrer`, `Landing Page URL`, each suffixed ` First` and ` Last` (e.g. "UTM Source First", "UTM Source Last").

**First vs last touch**: *Last* fields are overwritten on every submission. *First* fields are only sent if the contact has no value yet (the job reads the existing contact first), so a returning contact keeps their original first touch.

## 4. Operating notes
- Staff **may move fields into folders** in GHL (the API cannot create folders) but **must not rename them**. If you rename one, rename the matching string in `GhlFields.php` too (or the sync logs a "missing field" warning and skips it).
- If a field is missing, the enquiry still syncs; the admin shows "Synced, but missing custom fields: ...". Run `ghl:setup`.
- Tests never reach GHL: `phpunit.xml` force-blanks the GHL env values and the payload tests use no network.
- GHL's duplicate matching follows the sub-account's settings (email/phone). The job searches by email before upserting.
- To run the queue: see DEPLOYMENT.md (cron `queue:work --stop-when-empty`).

## 5. Troubleshooting
| Symptom | Likely cause |
|---|---|
| `ghl:test` HTTP 401 | Wrong/expired token or wrong sub-account. |
| HTTP 403 / "scope" | Token missing one of the scopes above. |
| HTTP 422 on upsert | A value in the wrong format (e.g. phone). See `ghl_error` on the enquiry. |
| Enquiry stuck on `pending` | Queue worker not running (cron missing) or `QUEUE_CONNECTION=database` with no worker. |
| Fields empty in GHL | `ghl:setup` not run, or fields renamed in GHL. |
