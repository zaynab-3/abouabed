# Abou Abed menu

Laravel 12, PHP 8.2–8.4, Blade, plain CSS and a small browser script for the cart and live menu updates. MariaDB with PDO MySQL and utf8mb4. No Node build. Prices are USD in whole cents. Each sandwich and bread combination is a standalone item.

## 0101 release workflow

Commit and push to GitHub first. Sync the Windows laptop from main. Build the cPanel ZIP from that checkout, retaining the commit ID in the filename. Keep secrets, user uploads and the live database outside Git. Deploy only after reviewing the target host and backup.

First checkout in PowerShell

```powershell
git clone https://github.com/zaynab-3/abouabed.git
Set-Location abouabed
composer install
```

Later updates from the laptop project directory

```powershell
git pull --ff-only origin main
if ($LASTEXITCODE -eq 0) { php release.php }
```

The ZIP goes one directory above the checkout. Requires Git, Composer 2 and CLI PHP with zip. Only tracked HEAD files are packaged. Production dependencies are installed separately in a temporary staging directory. Do not upload a working directory containing .env or .git.

## First install

1. Use a fresh MariaDB database and a dedicated user with privileges on that database. Use the hosting control panel or a local server. phpMyAdmin can inspect the resulting tables. No manual SQL import is needed.
2. Extract the release outside public_html. Set the domain document root to the extracted public directory only. Enable HTTPS, Apache rewrites, PHP PDO MySQL, mbstring, fileinfo, XML, ctype, curl, openssl and standard Laravel extensions. Ensure storage and bootstrap/cache are writable by the app.
3. Copy .env.example to .env once. Set APP_URL to the real HTTPS origin, DB_HOST, DB_DATABASE, DB_USERNAME and DB_PASSWORD. Keep production debug off. For local HTTP only use APP_ENV=local and SESSION_SECURE_COOKIE=false. Set APP_URL=http://127.0.0.1:8000 locally.
4. In the application directory with the correct PHP binary run the following. Replace the example email.

```sh
php artisan key:generate --force
php artisan migrate --seed --force
php artisan menu:admin owner@example.com
php artisan optimize
```

Use php artisan serve for local testing. For additional accounts append content_admin or ops_admin to the menu:admin command. Public registration is closed. Configure SMTP and sender details before enabling password reset by changing MAIL_MAILER to smtp.

5. Sign in at /admin. Edit Main in Branches and enter real English and Arabic names, address, map link, phone and WhatsApp number including country code, digits only. Blank WhatsApp disables ordering. Confirm translations and prices. Orders record a WhatsApp draft. The customer must send it in WhatsApp and staff must verify receipt. Contact messages are kept in the admin inbox.
6. Settings accepts separate English and Arabic logos with fallback. Replace the temporary --latin and --arabic font stacks in public/menu.css when brand files arrive. Set MENU_FRENCH=true and rebuild the config cache to enable French with the same Latin font. Missing French catalog translations fall back to English.
7. Check /up, /, /?lang=ar, /admin and an uploaded image on a real device. Keep ordering off until a destination has been configured.

## Live updates on shared hosting

Use a writable local storage/app/public directory shared by all PHP workers. On Hetzner leave public_html/storage absent. Laravel serves images and the version marker through the existing routes. Do not run storage:link. Each committed menu change publishes a random version in storage/app/public/menu-version.txt. Check that /storage/menu-version.txt serves that exact value over HTTPS and exclude this URL from proxy caching. Open a customer tab, change an item in admin and verify it updates without navigation. Visible tabs check every 1.8–2.2 seconds and retry more slowly on network errors. Hidden tabs check when visible again. Up to three shared banner images can be set under Menu Settings. New categories appear once they contain an available item.

## Subsequent releases

Back up the database, .env and storage/app/public. Extract into a new private release directory, preserve the existing .env and uploads, and keep the Laravel storage routes accessible. Run php artisan migrate --force and php artisan optimize, then switch the site document root to the new public directory. Never regenerate APP_KEY or reseed on routine updates. Keep the previous release and database backup for rollback.

## Tests

Use a separate development server with an empty, disposable database named abouabed_test. Grant the local test user access. Set the normal development connection credentials in .env, clear configuration cache and run php vendor/bin/phpunit. The test suite rebuilds abouabed_test. Never run it on production.
