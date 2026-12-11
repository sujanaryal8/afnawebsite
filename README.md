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

The homepage's **View More Profiles**, **View More News & Events**, and **View More Photos** buttons open full directory pages. On the Laravel site, profiles, news, gallery items, and the full-page headings are editable from the CMS dashboard. Profiles show biographies, news shows full descriptions and configured links, and gallery photos open full-size.

The right-hand iframe previews the real page as you edit; **Save** persists your changes. The browser also keeps a draft while you work. Contact submissions are stored in the database; email notifications are sent when mail is configured.

## Deploy

GitHub Pages menu destinations use clean paths such as `/afnawebsite/gallery/`. Keep the route folders, full-directory page folders, `route-loader.js`, `collection-loader.js`, `collection.css`, and the `data` directory alongside `index.html` when publishing. Menu routes load the shared homepage and scroll to the selected section; **View More** routes load all entries from `data/content.json`.

See [DEPLOY.md](./DEPLOY.md) for cPanel deployment instructions.
