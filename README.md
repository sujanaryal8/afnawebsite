# AFNA Website and CMS

The public AFNA site is a static GitHub Pages frontend driven by `data/content.json` plus section-specific CMS data under `data/cms/`. `content-client.js` merges these files for the site. This repository also contains an optional Laravel 13 CMS/backend for PHP hosting. GitHub Pages cannot run Laravel or PHP; use the Decap dashboard below for GitHub-hosted content editing. The optional Laravel app requires PHP 8.3 or newer and SQLite/PDO SQLite, GD, Fileinfo, ZIP, OpenSSL, and Mbstring extensions.

## Run the optional Laravel app locally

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

## Laravel CMS (optional PHP hosting)

- **Colors & Fonts:** pick a palette, adjust site colors and fonts, and upload the logo.
- **Hero:** add, remove, reorder, and caption photos; set rotation and overlay.
- **Popups:** configure up to two notices, images, text, auto-open, and delay.
- **Text:** edit every marked website text and its color, size, weight, italic, and font.
- **Members / Committee / News / Gallery:** add, edit, reorder, upload photos, and delete entries.
- **Messages:** review contact submissions, mark them read/unread, or delete them.
- **Account & Backup:** change the admin login email (username) and password; download or restore a ZIP backup of the database and uploaded images.

The homepage's **View More Profiles**, **View More News & Events**, and **View More Photos** buttons open full directory pages. On the Laravel site, profiles, news, gallery items, and the full-page headings are editable from the CMS dashboard. Profiles show biographies, news shows full descriptions and configured links, and gallery photos open full-size.

The right-hand iframe previews the real page as you edit; **Save** persists your changes. The browser also keeps a draft while you work. Contact submissions are stored in the database; email notifications are sent when mail is configured.

## Edit the GitHub Pages site

The GitHub Pages frontend combines `data/content.json` with the section files in `data/cms/`; updates committed to the repository are published by GitHub Pages. Open the **CMS Admin** link on the site to use the Decap dashboard, where branding, homepage content, popups, committee, profiles, news, gallery, and contact text are edited in separate sections. Longer text fields have a rich-text toolbar, and the website renders their Markdown formatting. Homepage news cards show excerpts up to 180 characters. On the full News & Events page, notices start with a 280-character preview, and **Read more** opens a popup with the complete notice. Image fields show recommended pixel dimensions and aspect ratios. Uploaded images are committed under `uploads/`. Leave `window.AFNA_BACKEND_URL` blank in `site-config.js` for this GitHub-backed setup.

Each GitHub Pages gallery item is an album: keep its cover photo and add any number of extra images under **Additional album photos**. The homepage cover opens a lightbox with previous/next controls, and the full gallery displays every image in the album.

The dashboard uses [Decap Turbo](https://turbo.decapcms.org/) for GitHub authentication. Its documented free plan is limited to one site and one seat. Follow the [Turbo setup guide](https://decapcms.org/docs/turbo-getting-started/) to connect it:

1. Create a Decap Turbo account and organization, connect GitHub, and install the Turbo GitHub App for **only** `sujanaryal8/afnawebsite`.
2. Create a Turbo site for repository `sujanaryal8/afnawebsite`, branch `main`, and config path `admin/config.yml`. Add `https://sujanaryal8.github.io/afnawebsite/admin/` as its admin interface URL.
3. Copy the Turbo site ID into `turbo_site_id` in `admin/config.yml`, then commit and publish the change.
4. Sign in at `https://sujanaryal8.github.io/afnawebsite/admin/` with a Turbo account that has access to this site.

The Turbo site ID is public configuration; never put GitHub passwords, OAuth secrets, or access tokens in this repository. Decap's default publishing mode commits edits directly to `main`, which triggers a Pages update. GitHub Pages cannot run Laravel/PHP or process contact form submissions; [DEPLOY.md](./DEPLOY.md) remains the optional PHP-hosting route for Laravel features.

## Deploy

Keep the menu route folders, full-directory page folders, `admin/`, `route-loader.js`, `site-config.js`, `content-client.js`, `collection-loader.js`, `collection.css`, the `data` directory, and `uploads/` alongside `index.html` when publishing to GitHub Pages. Menu clicks scroll to the selected section without changing the URL. **View More** links open separate pages containing all CMS entries.

The site loads `content-client.js` with a cache-version query in each page. Increment that version in all four HTML pages whenever the script changes. The full-view pages also version `collection-loader.js` and `collection.css`; bump those versions in all three full-view pages whenever either asset changes, so browsers do not reuse stale files.

See [DEPLOY.md](./DEPLOY.md) for cPanel deployment instructions.
