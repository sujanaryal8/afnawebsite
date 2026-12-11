# AFNA Website and CMS

The AFNA site uses Laravel 13, Blade, SQLite, and the existing Tailwind CDN design. PHP 8.3 or newer is required (Laravel 13 does not support PHP 8.2). Enable PHP extensions for SQLite/PDO SQLite, GD, Fileinfo, ZIP, OpenSSL, and Mbstring.

## Run locally

Install PHP and Composer (Laravel Herd is a convenient Windows option), then run these commands from this folder:

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

On macOS/Linux, use `cp .env.example .env` for the second command. Open the website at <http://127.0.0.1:8000> and the CMS at <http://127.0.0.1:8000/admin>.

The seeder creates `admin@afna.test` with password `password`. This is a local-only starter login: sign in, open **Account & Backup**, and change the login email (username) and password before deployment.

## Use the CMS

- **Colors & Fonts:** pick a palette, adjust site colors and fonts, and upload the logo.
- **Hero:** add, remove, reorder, and caption photos; set rotation and overlay.
- **Popups:** configure up to two notices, images, text, auto-open, and delay.
- **Text:** edit every marked website text and its color, size, weight, italic, and font.
- **Members / Committee / News / Gallery:** add, edit, reorder, upload photos, and delete entries.
- **Messages:** review contact submissions, mark them read/unread, or delete them.
- **Account & Backup:** change the admin login email (username) and password; download or restore a ZIP backup of the database and uploaded images.

The homepage's **View More Profiles**, **View More News & Events**, and **View More Photos** buttons open full directory pages at `/profiles`, `/news`, and `/gallery`. Profiles show a short introduction with an expandable **Full Profile** biography. News cards link to their configured URL and show the CMS link text (such as **Read more**) when a URL is set. Click a gallery photo to open it full-size.

The right-hand iframe previews the real page as you edit; **Save** persists your changes. The browser also keeps a draft while you work. Contact submissions are stored in the database; email notifications are sent when mail is configured.

## Deploy

GitHub Pages menu destinations use clean paths such as `/afnawebsite/gallery/`. Keep the route folders and `route-loader.js` alongside `index.html` when publishing; they load the shared homepage and scroll to the selected section.

See [DEPLOY.md](./DEPLOY.md) for cPanel deployment instructions.
