# CASHT Codebase — Detailed Analysis

> Scope: repository at `casht_revamp`, analyzed on 20 December 2026. This document describes the implementation observed in the repository. Intended or proposed behavior is not presented as existing behavior.

## 1. Project purpose

This Laravel application provides a public-facing CASHT (Center of Advanced Studies in Health & Technology) website and an administrative content management system. The current codebase includes:

- a public home page, blogs, events, announcements, partners, and universal pages;
- an admin dashboard, user management, roles, permissions, and dynamic menus;
- CRUD workflows for blogs, events, galleries, partners, announcements, and universal pages;
- Blade templates for the frontend and admin interface;
- Fortify-based authentication, two-factor authentication, and password reset flows;
- Spatie role/permission support and custom role-menu access control.

The controllers contain references to `Course`, `CourseCategory`, and `Instructor`, but complete matching implementations were not observed in the current `app/Models` directory. Parts of those flows may therefore be incomplete or stale.

## 2. Technology stack

### Backend

- PHP `^8.2` (local CLI observed: PHP 8.3.38)
- Laravel `^11.9`
- Laravel Fortify `^1.23`
- Spatie Laravel Permission `^6.9`
- Yajra DataTables
- Intervention/Image support is present in locked/vendor dependencies

### Frontend

- Blade templates
- Bootstrap/Mazer and project-specific public/admin assets
- Vite `^5.0`
- Laravel Vite Plugin `^1.0`
- Axios `^1.6.4`
- JavaScript and CSS from `resources/` and `public/assets/`

### Database and deployment

- The intended local database configuration is MySQL, with setup based on WAMP/MySQL.
- Laravel migrations define application schema.
- `laravel_crud.sql` is included as a SQL dump.
- Public uploads are intended to use `storage/app/public`, which requires `php artisan storage:link`.

## 3. Top-level structure

- `app/` — controllers, models, requests, providers, middleware, actions, and services.
- `bootstrap/` — Laravel bootstrapping and cached package/provider files.
- `config/` — framework and package configuration.
- `database/migrations/` — 31 migration files.
- `database/seeders/` — database seeders and factories.
- `resources/views/` — 137 Blade templates observed.
- `resources/css/` and `resources/js/` — Vite entry sources.
- `routes/web.php` — primary web routes.
- `public/` — document root, compiled assets, Mazer assets, images, CSS, and JavaScript.
- `storage/` — logs, caches, uploads, and runtime files.
- `tests/` — Laravel unit and feature tests.
- `composer.json` and `package.json` — PHP and Node.js dependencies.

## 4. Application boot and request lifecycle

1. The browser sends a request to `public/index.php`.
2. Laravel loads and configures the application through `bootstrap/app.php`.
3. Web routes are loaded from `routes/web.php`.
4. Global and route middleware handle sessions, authentication, custom menu access, and Spatie permissions.
5. A controller or route closure performs form-request validation, database/model operations, or a utility action.
6. Laravel returns Blade HTML, a redirect, or JSON.
7. Blade layouts and partials render the response, while static or Vite-managed assets are loaded by the browser.

## 5. Routing

`php artisan route:list --except-vendor` reported 120 routes.

### Public routes

- `/` — home content, including recent blogs, upcoming events, announcements, a gallery, and partners.
- `/blogs` and `/blog/{slug}` — blog listing and detail pages.
- `/events` and `/events/{slug}` — event listing and detail pages.
- `/partners` and `/partners/{partner}` — partner listing and detail pages.
- `/announcements` — announcement listing.
- `/admission`, `/employer`, and `/contact` — static or feature pages.
- `/page/{slug}` — universal page lookup by slug.
- `/{keyword}/{slug}` — universal page lookup by keyword and slug; this catch-all-style route is intentionally placed last.
- `/process-samples` and `/portals` — directly rendered Blade views.
- `/clear-cache` and `/ss` — HTTP utility routes that should be considered sensitive and protected or removed in production.

### Admin routes

Routes under `/admin` are authenticated and are organized by resource or setting:

- users;
- roles;
- permissions;
- menus/settings;
- blog categories and blogs;
- event categories and events;
- galleries;
- partners;
- announcement categories and announcements;
- universal pages.

## 6. Authentication and authorization

### Authentication

- Laravel Fortify handles login, registration, password reset, password confirmation, and two-factor challenge flows.
- `FortifyServiceProvider` registers custom Blade views and user/profile/password actions.
- Login and two-factor endpoints are limited to five attempts per minute by configured rate limiters.
- The `User` model uses Fortify's `TwoFactorAuthenticatable`, Laravel notifications, and Spatie's `HasRoles` trait.

### Authorization

- Spatie permission role/permission tables and middleware aliases are configured.
- Custom `RoleHasMenu` middleware compares the requested route URI with menus assigned to the authenticated user's roles.
- `ViewComposerServiceProvider` supplies allowed menus to views for authenticated users.
- The admin route group applies authentication, web, and custom menu middleware.
- Permission middleware declarations in controllers are largely commented or inactive. Effective access control may therefore depend heavily on menu middleware.
- `RoleHasMenu` allows a request to continue when no allowed menu URIs are found. This behavior should be reviewed carefully for security and expected fail-open/fail-closed semantics.

## 7. Important models

| Model | Responsibility |
|---|---|
| `User` | Authentication, two-factor state, and Spatie roles |
| `Blog` / `BlogCategory` | Blog content/categories and publication scope |
| `Event` / `EventCategory` | Event content/categories and structured JSON fields |
| `Gallery` | Gallery records and active-state filtering |
| `Partner` | Public partner records |
| `Announcement` / `AnnouncementCategory` | Announcement content/categories |
| `UniversalPage` | Modular CMS page sections and SEO |
| `Menu` / `RoleMenu` | Dynamic admin menus and role assignments |

### Model behavior

- `Blog`, `Event`, and `UniversalPage` generate a slug from the title or page title when a slug is empty.
- `Blog::published()` and `Event::published()` filter published records.
- Event and universal-page repeater fields are cast to arrays.
- Image URL accessors construct storage or public asset URLs.
- Primary relationships are Eloquent `BelongsTo` relationships.

## 8. Universal page CMS

`UniversalPage` is the most configurable content entity. A page can store optional sections for:

- hero;
- bullets;
- editor content;
- cards;
- process;
- calls to action;
- FAQ;
- quick facts;
- link boxes.

The admin `UniversalPageController`:

- normalizes repeater fields;
- stores featured, hero, and bullet images on the public disk;
- handles cards2 repeater images;
- sets enabled flags and a slug;
- creates and updates universal page records.

The frontend `UniversalPageController` serves only pages with active/status enabled records and supports lookup by slug or keyword plus slug.

## 9. Admin CRUD patterns

Most resources follow a similar pattern:

- the index controller returns a DataTables JSON response for AJAX requests and a Blade index view otherwise;
- create/edit actions render Blade forms;
- store/update actions use dedicated Form Request validation;
- controllers create or update Eloquent models;
- image/file fields are handled with `Storage::disk('public')`;
- success and error states are returned through flash messages.

Views commonly use `include/action.blade.php` and `include/form.blade.php` partials.

## 10. Database and migrations

The 31 migrations cover framework users/cache/jobs, Fortify columns, Spatie permissions, and CASHT content resources. The migration history is split across create, add-field, rename, and fix migrations.

Main conceptual tables include:

- `users`, `password_reset_tokens`, `sessions`, `cache`, and `jobs`;
- Spatie permission and role tables;
- `menus` and `role_menus`;
- `blog_categories` and `blogs`;
- `event_categories` and `events`;
- `galleries`;
- `partners`;
- `announcement_categories` and `announcements`;
- `universal_pages`.

The exact current schema should be reconciled between Laravel migrations and `laravel_crud.sql`; an older dump may differ from the evolved migrations.

## 11. Frontend and assets

Admin layouts are under `resources/views/layouts/`, while frontend layouts and partials are under `resources/views/frontend/layout/` and `resources/views/frontend/`.

Vite entry points are:

- `resources/css/app.css`;
- `resources/js/app.js`.

Much of the application's major styling and templates relies on `public/assets`, `public/mazer`, and Blade-specific scripts/assets. Consequently, a Vite build does not necessarily own every frontend resource.

## 12. Tests and validation status

An observed test run reported:

- unit example passed;
- feature application response passed;
- 2 tests and 2 assertions.

The tests are primarily Laravel scaffold examples. No substantial domain coverage was observed. High-priority targets include:

- route/menu authorization;
- Fortify login and two-factor flows;
- published blog/event scopes;
- universal page keyword/slug resolution;
- file upload/delete behavior;
- CRUD request validation.

## 13. Known risks and inconsistencies

1. **Missing Course/Instructor models:** controllers reference model classes that were not observed in `app/Models`.
2. **Route/middleware mismatch:** custom menu authorization depends on stored menu URIs matching route URIs.
3. **Exposed utility routes:** `/clear-cache` and `/ss` are risky and not appropriate public unauthenticated utilities.
4. **Inactive permission middleware:** controller permission declarations are commented and may not provide intended operation-level authorization.
5. **Duplicate route names:** frontend and admin blog detail routes share `blog.show`, which can make route generation ambiguous.
6. **Broad catch-all route:** `/{keyword}/{slug}` may conflict with future routes unless carefully managed.
7. **Possible schema drift:** evolving migrations and `laravel_crud.sql` require reconciliation.
8. **Sensitive configuration:** `.env` must not be committed or duplicated in documentation.
9. **Minimal test coverage:** key CMS and authorization behavior lacks focused tests.
10. **Possible stale views/controllers:** legacy generic education pages coexist with CASHT-specific active pages.

## 14. Recommended initial development setup

1. Decide whether setup will use migrations or an imported SQL dump.
2. Verify `.env.example` and local `.env` configuration.
3. Run `composer install` and `npm install`.
4. Run `php artisan storage:link`.
5. Use `php artisan migrate:fresh` only against a disposable database.
6. Verify seed coverage for required roles, menus, and users.
7. Run `npm run build` and `php artisan serve`.
8. Verify `php artisan route:list` and `php artisan migrate:status`.

See [README_CASHT_SETUP.md](../README_CASHT_SETUP.md) for detailed setup instructions.
