# CASHT Backend/CMS

CASHT ka Laravel 11 application public website aur backend CMS/admin panel provide karta hai. Is mein blogs, events, announcements, galleries, partners, universal pages, users, roles, permissions aur dynamic menus manage kiye jatay hain.

## Documentation

- [Detailed codebase analysis (Roman Urdu)](docs/CODEBASE_ANALYSIS.md)
- [Technology and dependency guide](docs/TECHNOLOGY_AND_DEPENDENCIES.md)
- [Architecture and request flows](docs/ARCHITECTURE_AND_REQUEST_FLOWS.md)
- [Windows local setup guide](README_CASHT_SETUP.md)

## Main features

- Public CMS pages and CASHT homepage
- Published blogs, events, announcements and partners
- Modular universal pages with hero, editors, cards, process, FAQ and CTA sections
- Authenticated admin panel
- User, role and permission management
- Dynamic role-based menus
- Rich-text/file uploads
- Yajra DataTables-backed admin indexes
- Fortify login, password reset and 2FA flows

## Technology

- PHP 8.2+
- Laravel 11
- Laravel Fortify
- Spatie Laravel Permission
- Blade
- Vite
- MySQL
- Yajra DataTables
- Mazer/public static assets

## Quick start

Windows setup ke liye [README_CASHT_SETUP.md](README_CASHT_SETUP.md) follow karein.

General sequence:

```powershell
composer install
npm install
Copy-Item .env.example .env   # only if .env does not exist
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Do not run `migrate:fresh` unless the target database is disposable.

## Useful checks

```powershell
php artisan route:list
php artisan migrate:status
php artisan test
npm run build
```

## Repository observations

- Current route surface has 120 web routes.
- 31 migration files are present.
- 137 Blade templates were observed.
- The existing test suite is currently minimal (Laravel scaffold tests).
- Some legacy controllers reference Course/Instructor models that are not present in the observed `app/Models` directory; these areas need reconciliation before relying on those flows.
- Utility routes `/clear-cache` and `/ss` should be protected or removed from public routing in production.

## Security

- Never commit `.env`, credentials or secrets.
- Keep `APP_DEBUG=false` in production.
- Review custom menu authorization and Spatie permission middleware before exposing admin features.
- Serve Laravel through a production server/configuration, not `php artisan serve`.
