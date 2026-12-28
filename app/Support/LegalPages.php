<?php

namespace App\Support;

/**
 * Starter text for the Terms, Privacy Policy and Cookie Policy pages. Used by PagesSeeder (fresh installs) and by the
 * migration that upgrades the old placeholder text. Tokens {company}, {email}, {address} are filled at render time
 * (fill_company). Anything not known is a [CONFIRM: ...] gap: never invent a fact here.
 */
class LegalPages
{
    public const NOTICE = '<p class="legal-notice"><strong>STARTER TEXT: not legal advice.</strong> Have a qualified solicitor review it and replace every [CONFIRM] item before relying on it. Remove this paragraph when done.</p>';

    public static function terms(): string
    {
        return self::NOTICE.<<<'HTML'
<h2>1. About these terms</h2>
<p>These terms apply to your use of this website and to enquiries you make to {company} ("we", "us"). Our registered details: [CONFIRM: registered company name, number and registered office]. Contact: {email}.</p>
<h2>2. Using this website</h2>
<p>You may use this website for lawful, personal purposes to learn about and enquire about trips. Please do not misuse it: no scraping, no attempts to break or overload it, and no false or misleading enquiries. Content, photos and trademarks on this site belong to us or our licensors and may not be copied without permission.</p>
<h2>3. Enquiries and quotes</h2>
<p>Submitting an enquiry or quote request does not create a booking and does not commit you or us. Itineraries, prices and availability shown on this website are a guide. A quote is subject to availability and to the terms stated in the quote. [CONFIRM: how long a quote stays valid.] Prices are shown in US dollars unless stated otherwise.</p>
<h2>4. Bookings, payments and cancellations</h2>
<p>[CONFIRM: deposit, balance due date, accepted payment methods, cancellation and amendment charges, and what happens if we must change or cancel a trip.]</p>
<p>[CONFIRM: whether package travel rules apply to these trips (for example the EU/Irish package travel regulations) and any financial protection or bonding.]</p>
<h2>5. SMS and phone contact</h2>
<p>If you give us your phone number and tick the consent box, you agree that {company} may contact you by phone and SMS about your enquiry, booking updates, itinerary updates, reminders and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase. You can withdraw consent at any time by replying STOP or emailing {email}. How we handle your data is explained in our <a href="/privacy-policy">Privacy Policy</a>.</p>
<h2>6. Travel insurance and your responsibilities</h2>
<p>[CONFIRM: whether travel insurance is required or recommended, passport / entry requirements guidance (for example the UK ETA for US citizens), and traveller conduct and medical-disclosure terms.]</p>
<h2>7. Our liability</h2>
<p>Nothing in these terms limits liability that cannot be limited by law, including for death or personal injury caused by negligence, or for fraud. [CONFIRM: liability limits, third-party suppliers (hotels, drivers, attractions), and force majeure wording.]</p>
<h2>8. Links to other websites</h2>
<p>This website may link to other websites. We are not responsible for their content or privacy practices.</p>
<h2>9. Changes to these terms</h2>
<p>We may update these terms. The version in force is shown at the top of this page. For a booking, the terms that apply are those in the booking confirmation.</p>
<h2>10. Governing law and complaints</h2>
<p>[CONFIRM: governing law and courts (for example the laws of Ireland), and how to complain.] Questions about these terms: {email}.</p>
HTML;
    }

    public static function privacy(): string
    {
        return self::NOTICE.<<<'HTML'
<h2>1. Who we are</h2>
<p>{company} is the controller of your personal data collected through this website. Our address: {address} [CONFIRM: registered company details]. Contact for privacy questions and to use your rights: <a href="mailto:{email}">{email}</a>. [CONFIRM: name or role of the person responsible for data protection, and whether a Data Protection Officer or EU representative is required.]</p>
<h2>2. What we collect</h2>
<ul>
<li><strong>What you give us:</strong> name, email address, phone number, and your trip details: destination, travel dates, party size, interests, budget and any message or special request you write in the quote form or quiz.</li>
<li><strong>Proof of consent:</strong> the exact consent wording you saw, the date and time, the terms version, your IP address, browser (user agent) and the page you sent the form from.</li>
<li><strong>Marketing source:</strong> campaign details such as UTM parameters and advertising click IDs (for example gclid), the referring site and your first landing page. We store these with cookies only if you accept marketing cookies; otherwise we only record the campaign details in the address of the page you sent the form from.</li>
<li><strong>Technical and cookie data:</strong> collected by cookies and similar tools according to your choices (see our <a href="/cookie-policy">Cookie Policy</a>).</li>
<li><strong>Anonymous visit counts:</strong> page views and unique visitors, counted without cookies. We keep only a one-way hash of your IP address and browser that changes every month, never the IP address itself.</li>
</ul>
<h2>3. Why we use it and our legal basis</h2>
<ul>
<li><strong>Answer your enquiry, prepare quotes and arrange your trip:</strong> steps you ask us to take before a contract, and performance of a contract (Article 6(1)(b) GDPR).</li>
<li><strong>Phone calls and SMS about your enquiry, booking, itinerary and support:</strong> your consent (Article 6(1)(a)), which you can withdraw at any time by replying STOP or emailing us.</li>
<li><strong>Keep a record of your consent and handle disputes:</strong> our legitimate interests in being able to prove consent (Article 6(1)(f)), and legal obligations.</li>
<li><strong>Keep the website and forms secure and stop spam</strong> (Google reCAPTCHA, a hidden anti-spam field and rate limiting): our legitimate interests (Article 6(1)(f)).</li>
<li><strong>Count visits to this website (page views and unique visitors):</strong> our legitimate interests in knowing how the site is used. No cookie is used, and the monthly hash is deleted after 25 months. We do not count visitors who send a Do Not Track or Global Privacy Control signal.</li>
<li><strong>Analytics and advertising measurement:</strong> your consent, given in the cookie banner (Article 6(1)(a); regulation 5(3) of the ePrivacy Regulations).</li>
<li><strong>Accounts, tax and legal records for bookings:</strong> legal obligation (Article 6(1)(c)).</li>
</ul>
<p>We do not make decisions about you by automated means that have legal or similarly significant effects.</p>
<h2>4. Who we share it with</h2>
<p>We share data only with service providers that process it for us, and only as needed:</p>
<ul>
<li>customer relationship management and messaging: HighLevel (GoHighLevel);</li>
<li>enquiry log: Google Sheets (Google);</li>
<li>website hosting: Hostinger;</li>
<li>form security: Google reCAPTCHA;</li>
<li>analytics and advertising, only if you accept the matching cookies: Google (Tag Manager, Ads, Analytics), Meta (Pixel), Microsoft (Clarity);</li>
<li>[CONFIRM: email provider, payment provider, and the suppliers we pass your trip details to (hotels, drivers, tour operators)].</li>
</ul>
<p>We do not sell your personal data for money. We may disclose data where the law requires it.</p>
<h2>5. Transfers outside the EEA</h2>
<p>Some of these providers are in the United States or elsewhere. Where your data leaves the European Economic Area we rely on a recognised safeguard, such as the EU–US Data Privacy Framework (where the provider is certified) or the European Commission's Standard Contractual Clauses. [CONFIRM: safeguard used for each provider.]</p>
<h2>6. How long we keep it</h2>
<p>[CONFIRM: retention periods, for example how long we keep an enquiry that did not become a booking, booking and accounting records, and consent records.] When the period ends we delete or anonymise the data.</p>
<h2>7. Your rights (EEA and UK visitors)</h2>
<p>You can ask us to give you a copy of your data, correct it, delete it, restrict or object to our use of it, and to move it to another provider. Where we rely on consent you can withdraw it at any time, which does not affect what we did before. Email <a href="mailto:{email}">{email}</a>; we aim to reply within one month. You can also complain to the Data Protection Commission, Ireland (<a href="https://www.dataprotection.ie" rel="noopener">dataprotection.ie</a>), or to your local data protection authority.</p>
<h2>8. US residents (California and other states)</h2>
<p>Depending on your state, you may have the right to know what personal information we collect, use and disclose, to access, correct and delete it, to opt out of the "sale" or "sharing" of personal information for cross-context behavioural advertising, and not to be treated unfairly for using these rights. In the last 12 months we collected the categories in section 2 (identifiers and contact details, trip preferences, internet activity from cookies, and approximate location from your IP address) for the purposes in section 3. We do not sell personal information for money. If you accept marketing cookies, Google and Meta may receive data that counts as "sharing" for advertising. To opt out, choose <em>Reject all</em> or switch Marketing off under <button type="button" class="link" data-cookie-settings>Cookie settings</button>; we also treat a Global Privacy Control signal from your browser as an opt-out. To use your other rights email <a href="mailto:{email}">{email}</a>. [CONFIRM: whether we meet the thresholds of the California Consumer Privacy Act or other state laws.]</p>
<h2>9. SMS messaging</h2>
<p>If you consent, we send SMS messages about your enquiry, booking, itinerary, reminders and customer support. Message frequency varies. Message and data rates may apply. Reply STOP to unsubscribe at any time or HELP for help. Consent is not a condition of purchase. [CONFIRM: mobile numbers and SMS consent are not shared with third parties for their own marketing.]</p>
<h2>10. Security</h2>
<p>We use encrypted connections (HTTPS), restrict who can open enquiries, and keep integration credentials encrypted. No online service is perfectly secure; if a breach affects you we will tell you and the regulator where the law requires.</p>
<h2>11. Children</h2>
<p>This website is for adults planning travel. We do not knowingly collect data from children under 16.</p>
<h2>12. Changes</h2>
<p>We may update this policy. The version number shown at the top changes when we make material changes.</p>
HTML;
    }

    public static function cookies(): string
    {
        return self::NOTICE.<<<'HTML'
<h2>1. What cookies are</h2>
<p>Cookies are small files stored on your device. We also use similar tools such as browser storage. When you first visit, a banner lets you accept all, reject all, or choose categories. Nothing for analytics or marketing loads until you agree. You can change your choice at any time with <button type="button" class="link" data-cookie-settings>Cookie settings</button> (also in the footer). We remember your choice for six months.</p>
<h2>2. Essential (always on)</h2>
<table>
<thead><tr><th>Name</th><th>Provider</th><th>Purpose</th><th>Lasts</th></tr></thead>
<tbody>
<tr><td>Session cookie (name ends "-session")</td><td>This site</td><td>Keeps your session and form state working</td><td>Session / 2 hours</td></tr>
<tr><td>XSRF-TOKEN</td><td>This site</td><td>Protects forms from forgery</td><td>2 hours</td></tr>
<tr><td>gbt_consent</td><td>This site</td><td>Remembers your cookie choice</td><td>6 months</td></tr>
<tr><td>gbt_quiz (browser storage)</td><td>This site</td><td>Saves your place in the trip quiz until you send it</td><td>Until the tab closes</td></tr>
<tr><td>reCAPTCHA cookies</td><td>Google</td><td>Stops spam on our forms. Loads only when you start a form. See Google's <a href="https://policies.google.com/privacy" rel="noopener">privacy policy</a></td><td>Set by Google</td></tr>
</tbody></table>
<h2>3. Analytics (only if you accept)</h2>
<table>
<thead><tr><th>Name</th><th>Provider</th><th>Purpose</th><th>Lasts</th></tr></thead>
<tbody>
<tr><td>_ga, _ga_*</td><td>Google (via Tag Manager)</td><td>Counts visits and shows how pages are used [CONFIRM: only if Google Analytics is set up in Tag Manager]</td><td>Up to 2 years</td></tr>
<tr><td>_clck, _clsk, CLID, MUID</td><td>Microsoft Clarity</td><td>Session recordings and heatmaps to improve the site [CONFIRM: only if Clarity is switched on]</td><td>Up to 1 year</td></tr>
</tbody></table>
<h2>4. Marketing (only if you accept)</h2>
<table>
<thead><tr><th>Name</th><th>Provider</th><th>Purpose</th><th>Lasts</th></tr></thead>
<tbody>
<tr><td>gt_first, gt_last</td><td>This site</td><td>Remember which advert or site brought you here, so we can tell which marketing works and attach it to your enquiry</td><td>30 days</td></tr>
<tr><td>_gcl_au, _gcl_aw, IDE and similar</td><td>Google Ads</td><td>Measure ad clicks and conversions [CONFIRM: only if Google Ads is switched on]</td><td>Up to 13 months</td></tr>
<tr><td>_fbp, _fbc</td><td>Meta (Facebook)</td><td>Measure Facebook and Instagram adverts [CONFIRM: only if the Meta Pixel is switched on]</td><td>Up to 3 months</td></tr>
</tbody></table>
<h2>5. Global Privacy Control and browser settings</h2>
<p>If your browser sends a Global Privacy Control signal we keep marketing cookies off. You can also block or delete cookies in your browser settings; some parts of the site, such as forms, may not work without essential cookies.</p>
<h2>6. More information</h2>
<p>See our <a href="/privacy-policy">Privacy Policy</a> for how we use personal data and your rights, or email <a href="mailto:{email}">{email}</a>.</p>
HTML;
    }
}
