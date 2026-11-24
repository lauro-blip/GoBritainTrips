# Go Britain Trips

Google Ads landing site (England and Wales tours). Laravel 12 + Blade + Tailwind v4 + Alpine, MySQL.

## Get running (XAMPP, Windows)

1. Start **MySQL** in the XAMPP control panel and create the database: `C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE gobritaintrips CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`
2. `composer install && npm install && copy .env.example .env && php artisan key:generate`
3. `php artisan migrate --seed && php artisan storage:link && npm run build && php artisan serve`

Open http://127.0.0.1:8000. Admin: http://127.0.0.1:8000/admin (set `ADMIN_SEED_EMAIL` / `ADMIN_SEED_PASSWORD` in `.env` before seeding).

Run the tests: `php artisan test`.

Full guides are in [docs/reference/](docs/reference/): XAMPP, deployment, admin guide, forms and tracking, GoHighLevel, SEO checklist, design system, image credits, and content still to confirm. Project rules for developers and AI assistants: [CLAUDE.md](CLAUDE.md).
