# Deployment

## Vercel deployment

This Laravel CMS runs on Vercel as a Docker-based container using FrankenPHP. Vercel's container filesystem is temporary, so production uses Neon PostgreSQL for database state and Cloudflare R2 for uploaded images.

### 1. Create the external services

1. Create a Neon PostgreSQL database and keep its pooled host, database name, username, and password. Use Neon’s pooled connection endpoint for Vercel.
2. Create a Cloudflare R2 bucket for site images. Create an R2 S3 API token with read/write access to that bucket, and attach a public custom domain to the bucket for image delivery.
3. Keep the R2 account endpoint, bucket name, access key, secret key, and public domain URL.

### 2. Connect the GitHub repository

Import the GitHub repository into Vercel. Keep the project root set to the repository root; the included `vercel.json`, `Dockerfile`, and `Caddyfile` configure the container and route Laravel requests.

Add these environment variables to the Vercel project (Production and Preview as appropriate):

Use a separate Neon database and R2 bucket for Preview deployments so preview CMS edits cannot change production content.

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://YOUR-DOMAIN
APP_KEY=base64:GENERATE-A-UNIQUE-KEY

DB_CONNECTION=pgsql
DB_HOST=YOUR-NEON-HOST
DB_PORT=5432
DB_DATABASE=YOUR-DATABASE
DB_USERNAME=YOUR-USERNAME
DB_PASSWORD=YOUR-PASSWORD
DB_SSLMODE=require

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync
LOG_CHANNEL=stderr

PUBLIC_STORAGE_DRIVER=s3
PUBLIC_STORAGE_VISIBILITY=private
AWS_ACCESS_KEY_ID=YOUR-R2-ACCESS-KEY
AWS_SECRET_ACCESS_KEY=YOUR-R2-SECRET
AWS_DEFAULT_REGION=auto
AWS_BUCKET=YOUR-R2-BUCKET
AWS_ENDPOINT=https://YOUR-ACCOUNT-ID.r2.cloudflarestorage.com
AWS_URL=https://YOUR-PUBLIC-R2-DOMAIN
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Generate `APP_KEY` once with `php artisan key:generate --show`; add the result to Vercel without committing it. Set `APP_URL` to the final HTTPS domain. The R2 public domain is used to serve uploaded images; do not use the private S3 API endpoint as `AWS_URL`.

R2 does not support S3 object ACL headers. Keep `PUBLIC_STORAGE_VISIBILITY=private`; public image delivery is controlled by enabling the bucket's public custom domain, not per-object ACLs.

### 3. Initialize the production database

Install Docker Desktop and the Vercel CLI, link this checkout to the Vercel project, then pull the Production environment into an ignored local file and run the first migration/seed from the application image:

```sh
vercel link
vercel env pull .env.production --environment production
docker build -t afna-vercel .
docker run --rm --env-file .env.production afna-vercel php artisan migrate --force --seed
```

This one-time seed creates the starter administrator (`admin@afna.test` / `password`) and initial site content. Sign in immediately and change the password. Do not use `--seed` for later deployments; run only `php artisan migrate --force` when new migrations are added.

### 4. Deploy and transfer existing CMS content

Deploy from the Vercel dashboard or run `vercel deploy --prod`. The `/up` health route is provided by Laravel.

To bring over existing local content, download a ZIP from **Account & Backup → Download backup** on the source CMS, then sign in to the new site and use **Account & Backup → Restore backup**. The restore reads the portable table data, imports it into PostgreSQL, and copies uploaded images to R2. It replaces the target CMS users too, so sign in afterward with the source site's administrator account and confirm the password and uploaded images.

Keep `.env.production` private and remove it from the machine when the migration is complete. Do not commit it. The container uses `stderr` logging; view application logs in Vercel.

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

DB_CONNECTION=sqlite
DB_DATABASE=/home/CPANEL_USER/afna/database/database.sqlite

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public
MAIL_MAILER=log
```

Generate a unique production `APP_KEY` locally with `php artisan key:generate --show`; keep it private and use it only for this site. Set `APP_URL` to the canonical HTTPS URL. Set the file and directory permissions so PHP can write to `database/database.sqlite`, `storage/`, and `bootstrap/cache/` (commonly 664 for files and 775 for directories, subject to the host's guidance).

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

- Visit `/` and `/admin/login`; sign in with the admin account from the uploaded database and confirm uploaded photos load.
- Change the admin login email and password if they were not already changed locally.
- Confirm `APP_DEBUG=false`, HTTPS `APP_URL`, and private `.env` placement.
- If SSH is available, run `php artisan config:cache` after the environment is final. Clear/rebuild that cache whenever `.env` changes.
- Store a downloaded CMS backup somewhere safe. The **Restore backup** action replaces the current site database and uploaded images.
