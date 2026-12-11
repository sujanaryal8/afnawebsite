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

## Connect GitHub Pages to the CMS

GitHub Pages serves the static frontend only; it cannot run Laravel or its database. Deploy this Laravel application on PHP hosting using [DEPLOY.md](./DEPLOY.md), set `AFNA_GITHUB_PAGES_ORIGIN=https://sujanaryal8.github.io` in the Laravel environment, then set `window.AFNA_BACKEND_URL` in `site-config.js` to the deployed Laravel base URL (for example, `https://cms.example.com`). Do not include `/admin` or `/api/site-content` in that value.

The static site then reads live, public website content from the Laravel `/api/site-content` endpoint, and the footer's **CMS Admin** link opens the Laravel login. If the backend URL is blank or the API is unavailable, the site uses its checked-in `data/content.json` snapshot. CMS edits appear on GitHub Pages once the backend is deployed and configured. Never place passwords, API keys, or other secrets in `site-config.js`.

## Deploy

Keep the menu route folders, full-directory page folders, `route-loader.js`, `site-config.js`, `content-client.js`, `collection-loader.js`, `collection.css`, and the `data` directory alongside `index.html` when publishing to GitHub Pages. Menu clicks scroll to the selected section without changing the URL. **View More** links open separate pages containing all CMS entries.

See [DEPLOY.md](./DEPLOY.md) for cPanel deployment instructions.
