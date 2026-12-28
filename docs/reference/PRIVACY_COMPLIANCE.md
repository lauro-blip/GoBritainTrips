# Privacy and cookie compliance (GDPR, US state laws, TCPA)

Not legal advice. Starter text for a solicitor to review. Scope chosen by the owner: EU/Irish GDPR + ePrivacy, US state privacy laws (CCPA/CPRA and similar) and TCPA SMS consent. The Philippines Data Privacy Act (RA 10173) and UK GDPR/PECR are NOT covered; add them if the company or team handling the data is in those places.

## What the site does now
| Requirement | How it is met | Where |
|---|---|---|
| Prior consent for non-essential cookies (ePrivacy 5(3), GDPR) | No tracking tag in the page source; GTM/Ads/Pixel/Clarity load only after the matching choice | `partials/tracking-head`, end of `resources/js/app.js` |
| Reject as easy as Accept | Banner has Reject all and Accept all side by side, plus Choose cookies | `partials/cookie-banner` |
| Withdraw / change at any time | Footer "Cookie settings" button; withdrawing purges cookies and reloads | `app.js`, footer |
| Consent record | `gbt_consent` cookie (v, a, m, time), 6 months | `app.js` |
| Attribution cookies need consent | `gt_first` / `gt_last` only with marketing consent; URL campaign params kept on the enquiry otherwise | `CaptureTracking`, `EnquiryService` |
| CCPA "do not sell/share" + GPC | Marketing off by default; Global Privacy Control forces it off; Privacy Policy section 8 | `app.js`, `LegalPages::privacy` |
| Proof of contact consent (GDPR, TCPA) | Exact wording, time, terms version, IP, user agent, page URL stored per enquiry; consent text fixed in `config/gotour.php` | `EnquiryService` |
| Transparency (Art. 13) | Privacy Policy: controller, data, purposes + lawful bases, recipients, transfers, retention, rights, DPC complaint | `LegalPages::privacy` |
| SMS rules (TCPA / carriers) | STOP/HELP, rates, not a condition of purchase, in the consent line, Terms and Privacy | consent text, `LegalPages` |
| Cookie list | Cookie Policy with name, provider, purpose, lifetime | `/cookie-policy` |

## Open items the owner must settle (each is a `[CONFIRM]` in the pages)
1. Legal company name, number, registered office (the footer address, Mullingar, was copied from the old site).
2. Who handles data protection; whether a DPO or EU representative is needed.
3. Retention periods (enquiries not booked, bookings/accounting, consent records).
4. Full processor list: email provider, payment provider, hotels/drivers; transfer safeguard per US provider (DPF or SCCs); signed data processing agreements with HighLevel, Google, Hostinger, Meta, Microsoft.
5. Whether Google Analytics, Ads, the Meta Pixel and Clarity are really used (the cookie table lists them conditionally).
6. Whether CCPA thresholds apply; SMS statement that numbers are not shared for third-party marketing.
7. Terms: deposit, cancellation, liability, governing law, package-travel rules, insurance.
8. A way to honour deletion/access requests (currently by email; enquiries can be deleted in Admin > Enquiries).
9. Production still uses Google's test reCAPTCHA keys; set real ones.
10. Record of processing and a breach procedure (internal documents, not on the site).

## Business effect
Visitors who reject marketing cookies are not measured by Ads/Meta and have no 30-day attribution cookie. Their enquiry still carries the UTM / gclid of the page they submitted from. Expect lower conversion reporting from rejecters; GTM's Consent Mode keeps modelled conversions where Google supports it.
