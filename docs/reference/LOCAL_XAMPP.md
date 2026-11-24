# Running locally on XAMPP (Windows)

Verified on: XAMPP PHP 8.2.12, Composer 2.11, Node 26 / npm 11, MySQL (XAMPP), Windows 11.

## 1. Requirements
- PHP **8.2+** (Laravel 12). Check: `C:\xampp\php\php.exe -v`
- `php.ini` (`C:\xampp\php\php.ini`) extensions enabled (remove the `;`): `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `curl`, `gd`, `intl`, `zip`, plus `exif` (image rotation). Restart Apache/MySQL after editing. Check: `php -m`.
- Composer and Node.js (LTS or newer) on your PATH. Make sure `php` is on PATH too (`C:\xampp\php`).

## 2. Database
Start **MySQL** in the XAMPP control panel, then either use phpMyAdmin (http://localhost/phpmyadmin) or:
```
C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE gobritaintrips CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```
`.env.example` already matches XAMPP defaults (`127.0.0.1:3306`, user `root`, empty password, database `gobritaintrips`). For a dedicated user instead of root:
```sql
CREATE USER 'gbt'@'localhost' IDENTIFIED BY 'choose-a-password';
GRANT ALL ON gobritaintrips.* TO 'gbt'@'localhost';
```
and set `DB_USERNAME` / `DB_PASSWORD` in `.env`.

## 3. Install and build
```
composer install
npm install
copy .env.example .env
php artisan key:generate
# set ADMIN_SEED_EMAIL and ADMIN_SEED_PASSWORD in .env (min 10 chars)
php artisan migrate --seed
php artisan storage:link
npm run build          # or: npm run dev   (live reload while editing views/CSS/JS)
```

## 4. View the site
**(a) php artisan serve** (simplest):
```
php artisan serve        # http://127.0.0.1:8000
```
If it fails on Windows, use PHP's built-in server directly:
```
php -S 127.0.0.1:8000 -t public vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```
(`php -S 127.0.0.1:8000 -t public server.php` also works if you copy that `server.php` into the project root.)

**(b) Apache virtual host** `gobritaintrips.test`:
1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, add:
```apache
<VirtualHost *:80>
    ServerName gobritaintrips.test
    DocumentRoot "C:/code/gobritaintrips/public"
    <Directory "C:/code/gobritaintrips/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```
(Make sure `Include conf/extra/httpd-vhosts.conf` is not commented in `C:\xampp\apache\conf\httpd.conf`, and `mod_rewrite` is loaded.)
2. As Administrator, add this line to `C:\Windows\System32\drivers\etc\hosts`: `127.0.0.1 gobritaintrips.test`
3. Set `APP_URL=http://gobritaintrips.test` in `.env`, restart Apache, browse to http://gobritaintrips.test.

The `.htaccess` in `public/` enables gzip and long caching for built assets (needs `mod_deflate`, `mod_expires`).

## 5. Mail, reCAPTCHA, queue
- **Mail**: `MAIL_MAILER=log` writes enquiry notification emails to `storage/logs/laravel.log` (search for "New enquiry"). For a real inbox UI use Mailpit (https://mailpit.axllent.org): run it, then set `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`, open http://localhost:8025.
- **reCAPTCHA**: `.env.example` ships Google's published **test keys**; the checkbox always passes locally (it shows a "for testing purposes only" banner). Real keys go in production `.env` or admin > Site settings.
- **Queue**: `QUEUE_CONNECTION=sync` locally: emails and CRM sync run immediately. To test a real worker: set `QUEUE_CONNECTION=database` and run `php artisan queue:work`.

## 6. Tests
```
php artisan test
```
Uses in-memory SQLite (`pdo_sqlite` must be enabled) and never contacts GoHighLevel or Google. If you ran `config:cache`, run `php artisan optimize:clear` first.

## 7. Make it fast locally (OPcache)
XAMPP ships with PHP's OPcache **off**, which makes every Laravel request recompile the framework (about 1.3s to first byte here, about 0.5s with it on). In `C:
mpp\php\php.ini` remove the `;` from `zend_extension=opcache` and `opcache.enable=1`, then restart Apache. Real hosts have OPcache on. Also keep `CACHE_STORE=file` in `.env` (the default in `.env.example`).

## 8. Troubleshooting
| Problem | Fix |
|---|---|
| Apache will not start: port 80/443 in use | Another app (IIS, Skype, World Wide Web Publishing) is using it. Stop it, or change `Listen 80` in `httpd.conf`. Use `php artisan serve` instead. |
| `could not find driver` / `Class "IntlDateFormatter"` / blank images | Enable the missing extension in `php.ini` (see section 1) and restart. |
| `SQLSTATE[HY000] [1049] Unknown database` | Create the database (section 2). `SQLSTATE[HY000] [2002]`: MySQL is not running. |
| `The stream or file ... laravel.log could not be opened` / permission denied | Make `storage` and `bootstrap/cache` writable by your user. Run `php artisan storage:link`. |
| **419 Page Expired** | Session/CSRF problem: clear cookies for the site, make sure `APP_URL` matches the URL you browse, run `php artisan config:clear`, and ensure the `sessions` table exists (`php artisan migrate`). |
| Styles missing / "Vite manifest not found" | Run `npm run build` (or keep `npm run dev` running). |
| Forms say they cannot load the security check | You are offline or blocking google.com/recaptcha. |
| Changes to seeders not visible | Seeders never overwrite existing rows. Edit in admin, or `php artisan migrate:fresh --seed` (wipes local data). |
