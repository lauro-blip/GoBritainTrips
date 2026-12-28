# Deployment: shared cPanel hosting

Generic steps for a shared cPanel host with PHP 8.2+, MySQL and cron. Adjust paths to your account.

## Before you start
- PHP **8.2+** selected for the domain (cPanel > Select PHP Version / MultiPHP Manager) with extensions: `mbstring openssl pdo_mysql fileinfo curl gd intl zip exif` (`gd` needs WebP support).
- A MySQL database and user (cPanel > MySQL Databases). Note host (usually `localhost`), name, user, password.
- SSL certificate active (AutoSSL / Let's Encrypt) for https://gobritaintrips.com.

> Make sure **OPcache is enabled** for the domain (cPanel > Select PHP Version > Extensions: `opcache`): it roughly halves response time.

## 1. Build locally (the server does not need Node)
```
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```
Upload the project **including `vendor/` and `public/build/`**, but **not** `node_modules`, `.env`, `.git`, `storage/logs/*`.

## 2. Folder layout (recommended: keep code outside the web root)
- Upload the whole project to `/home/USER/gobritaintrips/`.
- Make the domain's document root `/home/USER/gobritaintrips/public` (cPanel > Domains > set Document Root). If the host does not allow that, put the contents of `public/` into `public_html/` and edit `public_html/index.php` so the two `require` paths point to `../gobritaintrips/vendor/autoload.php` and `../gobritaintrips/bootstrap/app.php`.

## 3. Production `.env`
Copy `.env.example` to `.env` on the server and set:
```
APP_NAME="Go Britain Trips"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://gobritaintrips.com
DB_HOST=localhost  DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
CACHE_STORE=file
MAIL_MAILER=smtp  MAIL_HOST=...  MAIL_PORT=587  MAIL_USERNAME=...  MAIL_PASSWORD=...  MAIL_FROM_ADDRESS=info@gobritaintrips.com
RECAPTCHA_SITE_KEY=<real v2 checkbox key>   RECAPTCHA_SECRET_KEY=<real secret>
GHL_API_TOKEN=<PIT>   GHL_LOCATION_ID=<sub-account id>      # leave blank to keep CRM sync off
ADMIN_SEED_EMAIL=you@yourdomain   ADMIN_SEED_PASSWORD=<long unique password>
```
Never commit `.env`. Create reCAPTCHA keys at https://www.google.com/recaptcha/admin (type: **v2 "I'm not a robot" checkbox**, add the domain).

## 4. First-time commands (cPanel Terminal or SSH)
```
cd ~/gobritaintrips
php artisan key:generate --force
php artisan migrate --force --seed        # seeds content + the first admin from .env
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan ghl:setup && php artisan ghl:test    # only once GHL keys are in .env
```
If `storage:link` is not possible (no symlinks), create the link in cPanel or copy `storage/app/public` to `public/storage` after each upload.

After the first login, **change the admin password** (Admin users) and then blank `ADMIN_SEED_PASSWORD` in `.env`.

## 5. Queue worker (emails and CRM sync)
Shared hosting cannot keep a daemon running, so add a **cron job** (cPanel > Cron Jobs) every minute:
```
* * * * * /usr/local/bin/php /home/USER/gobritaintrips/artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1
```
(Use the PHP path shown by your host, e.g. `/opt/cpanel/ea-php82/root/usr/bin/php`.) On a VPS use Supervisor running `php artisan queue:work --sleep=3 --tries=5`. With `QUEUE_CONNECTION=sync` jobs run inside the request instead (works, but slower form submits and no retry).

## 6. Scheduler
No scheduled tasks are defined yet. If you add some later, add: `* * * * * php /home/USER/gobritaintrips/artisan schedule:run >> /dev/null 2>&1`.

## 7. Sitemap
`/sitemap.xml` and `/robots.txt` are generated automatically from the database. After launch submit `https://gobritaintrips.com/sitemap.xml` in Google Search Console.

## 8. Updating the site later
1. Build locally, upload changed files (and `public/build/`).
2. `php artisan migrate --force`
3. `php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan queue:restart`

## 9. Post-deploy checks
Run through `SEO_CHECKLIST.md`. Submit a test enquiry from a phone and confirm: it appears in admin, the staff email arrives, the GHL contact is created with UTM fields (open the site with `?utm_source=test&utm_campaign=test&gclid=test`), and the Thank You page fires the GTM event.

## Production (gobritaintrips.com) - live since 2026-12-22
- Hostinger account `u514035692` (shared with other sites). App in `~/domains/gobritaintrips.com/laravel_app`; `public_html` is a symlink to `laravel_app/public`. PHP 8.2, no `exec` (so `php artisan storage:link` fails: the `public/storage` symlink was created by hand with `ln -s`). No composer on the server: `vendor/` is uploaded (built with `composer install --no-dev`), and `route:cache` must NOT be used (route closures).
- `.env` is on the server only (APP_ENV=production, APP_DEBUG=false, own DB `u514035692_britaintripsai`). reCAPTCHA keys: set real ones in admin > Trust & tracking (the `.env` still has Google's public test keys until then).
- The old WordPress site was moved to `public_html_wp_backup_20261222` (its `wp-content/uploads` is symlinked at `/wp-content/uploads` so old image URLs keep working). Backups: `~/backups/gobritaintrips-wp-files-20261222.tgz` and `gobritaintrips-wp-db-20261222.sql.gz`.
- **Rollback to WordPress**: `cd ~/domains/gobritaintrips.com && rm public_html && mv public_html_wp_backup_20261222 public_html` (takes effect immediately; the Laravel app and its database stay in place).
- GoHighLevel: token + Location ID were copied from the old `ghl.php` into admin > GoHighLevel; all custom fields the site writes exist (the existing GHL field is named `Special request`, lower-case r).

## Ad tracking settings (added Dec 2026)

* `.env`: `GTM_ID=` (only used when no ID is saved in Admin > Trust & tracking) and `TRACKING_ENVS=production` (tracking tags are emitted only when `APP_ENV` is in this list; set it to include `staging` if you want tags on a staging copy).
* After deploying: `php artisan migrate --force` (updates the cookie policy to 90 days), then `config:clear`, `config:cache`, `view:clear`.
* Admin > GoHighLevel > **Create missing fields** once, so `MSCLKID` and `FBCLID` (First and Last) exist in GHL.
* Admin > Site settings > notification emails: also receives the "did not reach GoHighLevel" alert. Production mail is `log` until SMTP is set up in `.env`.
* Hostinger cron (only if `QUEUE_CONNECTION=database`; with `sync` no cron is needed): `* * * * * /usr/bin/php /home/u514035692/domains/gobritaintrips.com/laravel_app/artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1` (check the PHP path in hPanel > Advanced > PHP).
