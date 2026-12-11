# Deployment

## cPanel deployment

Laravel 13 requires PHP 8.3 or newer. Confirm the hosting account also enables `pdo_sqlite`, `sqlite3`, `gd`, `fileinfo`, `zip`, `mbstring`, and `openssl`. If the host only offers PHP 8.2, it cannot run this Laravel 13 application.

## 1. Prepare the project

1. Run the local setup in [README.md](./README.md), then sign in and change the starter admin login email (username) and password.
2. Keep the local `database/database.sqlite` and uploaded files; they contain the seeded site and your edits.
3. If you have SSH, upload the project (excluding `.env`, `node_modules`, and local caches), then run from the project directory:

   ```sh
   composer install --no-dev --optimize-autoloader
   ```

4. Without SSH, run that Composer command locally with PHP 8.3+ and upload the resulting `vendor/` folder along with the project. Build dependencies for the same PHP version used by cPanel.

Do not upload the project's `.env` unchanged. Create a production `.env` as described below, and never put it in a public directory.

## 2. Set the document root

**Preferred:** In cPanel Domains, set the domain document root to the project's `public/` directory, for example `/home/CPANEL_USER/afna/public`. Keep the rest of Laravel outside the document root.

**If cPanel requires `public_html`:**

1. Keep the Laravel project outside `public_html`, for example `/home/CPANEL_USER/afna`.
2. Copy the *contents* of the project's `public/` folder into `public_html` (including `.htaccess`).
3. Edit `public_html/index.php`. Replace the maintenance, Composer, and bootstrap paths with absolute paths:

   ```php
   if (file_exists($maintenance = '/home/CPANEL_USER/afna/storage/framework/maintenance.php')) {
       require $maintenance;
   }
   require '/home/CPANEL_USER/afna/vendor/autoload.php';
   $app = require_once '/home/CPANEL_USER/afna/bootstrap/app.php';
   ```

   Replace `CPANEL_USER` with the actual account name. Keep the remaining request-handling code unchanged.
4. Do not copy `.env`, `vendor/`, or any other Laravel source files into `public_html`.

## 3. Configure production

Create `.env` in the Laravel project root with production values. Example for the recommended SQLite setup:

```dotenv
APP_NAME="AFNA Website"
APP_ENV=production
APP_KEY=base64:USE_A_UNIQUE_KEY
APP_DEBUG=false
APP_URL=https://www.example.com
AFNA_GITHUB_PAGES_ORIGIN=https://sujanaryal8.github.io

DB_CONNECTION=sqlite
DB_DATABASE=/home/CPANEL_USER/afna/database/database.sqlite

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
MAIL_MAILER=log
```

Generate a unique production `APP_KEY` locally with `php artisan key:generate --show`; keep it private and use it only for this site. Set `APP_URL` to the canonical HTTPS URL. Set the file and directory permissions so PHP can write to `database/database.sqlite`, `storage/`, and `bootstrap/cache/` (commonly 664 for files and 775 for directories, subject to the host's guidance).

The public content endpoint at `/api/site-content` allows browser reads only from the configured GitHub Pages origin and returns public CMS content with absolute image URLs. After deployment, set `window.AFNA_BACKEND_URL` in the GitHub Pages `site-config.js` file to this Laravel base URL, then publish the static site. The CMS login remains on the PHP host at `/admin/login`.

SQLite avoids needing a database server. For a no-SSH initial setup, upload the seeded local `database/database.sqlite` to the path in `DB_DATABASE`, plus `storage/app/public/`. That database contains the admin account and your current content. Alternatively, once the site has a migrated database, use **Account & Backup → Restore backup** to restore a ZIP downloaded from the local CMS.

To switch to MySQL later, set `DB_CONNECTION=mysql` and the `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values in `.env`. Provision the Laravel schema first (using SSH/Terminal and `php artisan migrate --seed`, or your host's database tools); changing the connection alone cannot create a missing schema. The CMS backup ZIP includes a portable database copy and can restore content into either configured driver.

If mail is configured, replace `MAIL_MAILER=log` with the cPanel SMTP details and set `MAIL_FROM_ADDRESS` / `MAIL_FROM_NAME`. Contact form messages are still saved in the CMS if email delivery is unavailable.

## 4. Link uploaded images

With SSH, run:

```sh
php artisan storage:link
```

Without SSH, copy `deploy/create-storage-link.php` into the served public directory. Edit its placeholder token to a long random value and, for the `public_html` layout, change `$projectRoot` to the full Laravel project path. Visit:

```text
https://www.example.com/create-storage-link.php?token=YOUR_RANDOM_TOKEN
```

The script creates `public/storage` pointing to `storage/app/public` and deletes itself after success. If the host disables PHP symlinks, ask cPanel support to create that link; do not leave the setup script online.

## 5. Final checks

- Visit `/`, `/admin/login`, and `/api/site-content`; sign in with the admin account from the uploaded database and confirm uploaded photos load.
- Change the admin login email and password if they were not already changed locally.
- Confirm `APP_DEBUG=false`, HTTPS `APP_URL`, and private `.env` placement.
- If SSH is available, run `php artisan config:cache` after the environment is final. Clear/rebuild that cache whenever `.env` changes.
- Store a downloaded CMS backup somewhere safe. The **Restore backup** action replaces the current site database and uploaded images.
