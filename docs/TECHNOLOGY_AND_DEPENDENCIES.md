# Technology and Dependency Guide

## Runtime

| Component | Declared or observed version | Purpose |
|---|---|---|
| PHP | Composer `^8.2`; local CLI observed 8.3.38 | Application runtime |
| Laravel Framework | `^11.9` | Routing, MVC, ORM, validation, and framework infrastructure |
| Laravel Fortify | `^1.23` | Login, registration, password reset, profile/password updates, and 2FA backend |
| Spatie Permission | `^6.9` | Roles and permissions |
| Yajra DataTables | Installed package used by admin modules | AJAX-backed admin tables |
| Intervention/Image | Locked/vendor package | Image processing support |
| Node.js/npm | npm lockfile present | Frontend tooling |
| Vite | `^5.0` | Asset bundling and development server |
| Axios | `^1.6.4` | Browser HTTP requests |
| MySQL | Referenced in setup and `.env` configuration | Primary application database |

## PHP dependencies

Key direct runtime dependencies in `composer.json` include:

- `laravel/framework`;
- `laravel/fortify`;
- `laravel/tinker`;
- `spatie/laravel-permission`.

Direct development dependencies include:

- `evdigiina/generator`;
- Faker;
- Laravel Pint;
- Laravel Sail;
- Mockery;
- Collision;
- PHPUnit.

The repository contains `vendor/` and `composer.lock`. For a normal fresh setup, use `composer install` to restore the locked dependency versions instead of updating dependencies unnecessarily.

## Node.js dependencies

`package.json` declares a small direct frontend toolchain:

- `axios`;
- `laravel-vite-plugin`;
- `vite`.

The admin and public interfaces also use vendored/static assets under `public/`, so this is not a single npm-managed SPA stack.

## Laravel providers

Providers explicitly registered in `bootstrap/app.php` include:

- `FortifyServiceProvider`;
- `ViewComposerServiceProvider`.

Laravel's standard framework providers are loaded through the normal Laravel bootstrap process.

## Important configuration files

- `config/auth.php` — authentication guards and providers;
- `config/fortify.php` — Fortify features, routes, and options;
- `config/permission.php` — Spatie permission tables and cache behavior;
- `config/filesystems.php` — local/public storage disks;
- `config/database.php` — database connections;
- `config/generator.php` — CRUD generator configuration;
- `config/datatables.php` — DataTables behavior.

## Storage

Publicly served uploads are intended to use Laravel's `public` disk. Observed upload folders include:

- `blogs/content`;
- `pages/featured`;
- `pages/hero`;
- `pages/bullets`;
- `pages/cards2`.

Run `php artisan storage:link` and ensure that the web server exposes `public/storage`.

## Assets

- Vite entries: `resources/css/app.css` and `resources/js/app.js`;
- static third-party/UI assets: `public/assets` and `public/mazer`;
- compiled build output: `public/build`;
- Blade templates reference both Vite-managed and static paths.

## Version-control considerations

Check `.gitignore` before committing generated or local resources:

- `vendor/`;
- `node_modules/`;
- `.env`;
- storage runtime/cache outputs;
- build outputs, if ignored.

## Purpose of major dependencies

- **Laravel:** MVC structure, routing, ORM, validation, sessions, storage, and framework services.
- **Fortify:** authentication backend features without requiring a separate frontend authentication application.
- **Spatie Permission:** roles, permissions, and related middleware.
- **Yajra:** server-side AJAX admin tables.
- **Blade:** server-rendered application templates.
- **Vite:** compilation and development serving for the npm-managed asset pipeline.
- **Public assets/Mazer:** theme, admin UI, and legacy/static frontend resources.

## Compatibility considerations

- The terminal PHP used for Composer and Artisan must satisfy the project's constraints and load required extensions.
- WAMP's PHP and terminal/PATH PHP may be different installations.
- `composer.lock` is the source of truth for PHP package versions.
- `package-lock.json` is the source of truth for npm package versions.
- `laravel_crud.sql` and migrations may contain overlapping or older schema definitions; validate against a disposable database before relying on dump import.
