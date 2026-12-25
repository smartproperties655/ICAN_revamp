from pathlib import Path

readme = r"""# CASHT Backend — Local Setup Guide (Windows)

This guide explains how to install, configure, run, and troubleshoot the CASHT Laravel backend locally on Windows.

## 1. Prerequisites

Install and verify:

- **PHP 8.5 recommended for this project's current locked dependencies** (PHP 8.6 may cause dependency/platform compatibility issues)
- Composer
- Node.js and npm
- WAMP / MySQL
- Git (if cloning the repository)

Make sure the PHP used in PowerShell is the intended version and has these extensions enabled:

- `pdo_mysql`
- `mbstring`
- `openssl`
- `fileinfo`
- `curl`
- `zip`
- `xml`

Check your CLI PHP:

```powershell
php -v
where.exe php
php --ini
php -m
php -r "var_dump(extension_loaded('pdo_mysql'));"
```

The last command should return `bool(true)`. If it returns `bool(false)`, enable `pdo_mysql` in the `php.ini` file shown by `php --ini`, then reopen PowerShell and verify again.

> WAMP's PHP and PowerShell's PHP may be different installations. Composer and Artisan use the PHP found in your terminal's PATH.

## 2. Open the project folder

Example path used during setup:

```powershell
cd "C:\Users\sures\Documents\Project\CASHT\casht_revamp\casht_backend-main"
```

Run all project commands from the folder containing `artisan`, `composer.json`, and `package.json`.

## 3. Install PHP dependencies

```powershell
composer install
```

Use `composer install` to install the versions recorded in `composer.lock`.

Avoid `composer update` unless you intentionally want to change dependency versions. Do not use `--ignore-platform-reqs` as a routine fix.

## 4. Create the MySQL database in WAMP/phpMyAdmin

1. Start WAMP and make sure the MySQL service is running.
2. Open `http://localhost/phpmyadmin/`.
3. Log in using your local MySQL account. A common default WAMP account is username `root` with an empty password, but use your actual configured credentials.
4. Open **Databases**.
5. Create a database named `casht_db`.
6. Select collation `utf8mb4_unicode_ci` if available.

Do not manually create Laravel tables. The migrations create them.

## 5. Configure `.env`

Ensure a `.env` file exists in the project root. If it does not, copy `.env.example`:

```powershell
Copy-Item .env.example .env
```

Edit `.env` and configure the relevant values. Example:

```env
APP_NAME=CASHT
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ican_db
DB_USERNAME=root
DB_PASSWORD=
```

Set `DB_PASSWORD` to your actual MySQL password if it is not blank. Keep `.env` private; do not commit credentials to Git.

## 6. Generate the Laravel application key

```powershell
php artisan key:generate
```

If Laravel reports that `APP_KEY` is missing from `.env`, verify that the file is named exactly `.env` (not `.env.txt`) and is in the project root. Then retry.

Do not regenerate the key on an already configured environment without a reason; changing it can invalidate encrypted data or sessions.

## 7. Clear cached configuration and run migrations

```powershell
php artisan config:clear
php artisan migrate
```

If you need to rebuild the database from scratch **and are willing to delete all existing data**, use:

```powershell
php artisan migrate:fresh
```

**Warning:** `migrate:fresh` drops all tables and permanently deletes their data. Do not run it on a database containing data you need.

## 8. Install frontend dependencies and build assets

```powershell
npm install
npm run build
```

If npm reports vulnerabilities, review them first:

```powershell
npm audit
```

Do not automatically run `npm audit fix --force`; it can introduce breaking dependency upgrades. Review package changes and test the application before applying fixes.

## 9. Start the Laravel development server

```powershell
php artisan serve
```

Open:

- Website: `http://127.0.0.1:8000`

Keep the terminal window open while using the site. Press `Ctrl+C` to stop the server.

If port 8000 is occupied:

```powershell
php artisan serve --port=8001
```

Then open `http://127.0.0.1:8001` and update `APP_URL` if the application depends on it.

## 10. Useful development commands

```powershell
# Show registered routes
php artisan route:list

# Clear Laravel configuration cache
php artisan config:clear

# Clear all common Laravel caches
php artisan optimize:clear

# Check migration status
php artisan migrate:status

# Run pending migrations
php artisan migrate

# Build frontend assets
npm run build

# Run Laravel server
php artisan serve
```

## 11. Troubleshooting

### `could not find driver`

CLI PHP does not have the MySQL PDO driver enabled.

```powershell
php --ini
php -m
php -r "var_dump(extension_loaded('pdo_mysql'));"
```

Enable `extension=pdo_mysql` in the active `php.ini`. Confirm the extension DLL exists in the configured PHP `ext` directory, reopen PowerShell, and check that the result is `bool(true)`.

### `Access denied for user` / database connection error

Check that:

- WAMP's MySQL service is running.
- `.env` has the correct database name, username, password, host, and port.
- The MySQL account has permission to access the database.

Then run:

```powershell
php artisan config:clear
php artisan migrate
```

### `No APP_KEY variable was found`

Check that `.env` exists in the project root and is not accidentally named `.env.txt`. Then run:

```powershell
php artisan key:generate
```

### Page returns 404 / Page Not Found

Inspect registered routes:

```powershell
php artisan route:list
```

Check the exact URL, `routes/web.php`, the route's controller, and—if the page is database-driven—the matching record/slug in the relevant table. A server request log showing a URL and response time alone does not prove that the request returned 200 or 404.

### CSS or JavaScript is missing

Build the frontend again:

```powershell
npm install
npm run build
```

Check browser developer tools for failed asset requests and verify the app's asset paths.

### Composer dependency or PHP version conflict

Check:

```powershell
php -v
where.exe php
composer check-platform-reqs
```

Use a PHP version compatible with the package versions in `composer.lock`. For the current locked dependencies, PHP 8.5 is the safer target than PHP 8.6.

## 12. Typical startup sequence after the first setup

When dependencies and `.env` are already configured, normally start WAMP/MySQL and then run:

```powershell
cd "C:\Users\sures\Documents\Project\CASHT\casht_revamp\casht_backend-main"
php artisan config:clear
php artisan migrate
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Security reminders

- Never commit `.env`, passwords, API keys, or production secrets.
- Keep `APP_DEBUG=true` only for local development; disable it in production.
- Do not expose the local development server publicly as a production server.
- Back up database data before destructive migration commands.
"""
path = Path("/mnt/data/README_CASHT_SETUP.md")
path.write_text(readme, encoding="utf-8")
print(f"Created: {path}")
