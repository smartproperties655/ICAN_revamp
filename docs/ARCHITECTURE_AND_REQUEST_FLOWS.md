# Architecture and Request Flows

## High-level architecture

```text
Browser
  -> public/index.php
  -> Laravel application (bootstrap/app.php)
  -> web middleware and route
  -> controller or route closure / Form Request
  -> Eloquent model
  -> MySQL
  <- Blade view / redirect / JSON
  <- browser/static assets
```

This is a server-rendered Laravel MVC/CMS application. It is not a Laravel API paired with a separate JavaScript SPA; most interactions return Blade HTML, while admin indexes use Yajra DataTables AJAX.

## Public home page flow

1. `GET /` maps to `Frontend\HomeController@index`.
2. The controller loads published recent blogs and upcoming/published events.
3. It loads active announcements, an active gallery, and active partners.
4. The `frontend.casht_welcome` Blade view renders those collections.

## Public blog flow

1. `GET /blogs` calls `all_blogs`.
2. `Blog::published()` filters for published records.
3. Results are paginated with nine records per page.
4. `GET /blog/{slug}` loads the matching published blog.
5. Related blogs are selected from the same category, excluding the current blog.

## Public universal page flow

Universal pages have two route forms:

- `/page/{slug}`;
- `/{keyword}/{slug}`.

Both frontend actions require `status = true`. The keyword route additionally requires a match on `url_keyword`.

The universal-page Blade view uses enabled-section flags and array casts to render:

- hero;
- bullets;
- editors;
- cards;
- process;
- CTA;
- FAQ;
- quick facts;
- link boxes.

## Admin CRUD flow

Typical resource requests follow this pattern:

```text
GET /admin/{resource}
  -> authentication and custom RoleHasMenu
  -> Controller@index
  -> DataTables or Blade

POST /admin/{resource}
  -> Form Request validation
  -> Controller@store
  -> file handling and boolean conversion
  -> Eloquent create
  -> redirect with a flash message
```

Edit, update, and delete operations follow Laravel resource-controller conventions. File-handling controllers may remove superseded public-disk files.

## Authentication flow

Fortify routes/features are configured in `config/fortify.php` and `FortifyServiceProvider`.

- Login: credentials are submitted to Fortify, the session is created, and a two-factor challenge may follow.
- Registration: `CreateNewUser` creates the user.
- Password reset: Fortify sends and processes reset requests.
- Profile/password updates: Fortify action classes apply updates.
- Two-factor authentication: Fortify challenge handling is combined with `TwoFactorAuthenticatable`.

## Menu and role flow

1. The user authenticates.
2. Spatie's `HasRoles` trait provides assigned roles.
3. `role_menus` maps roles to menu IDs.
4. `ViewComposerServiceProvider` supplies allowed visible menus to views.
5. `RoleHasMenu` compares the requested route URI with menu URIs allowed for the user's roles.
6. Empty or denied allowed-menu behavior follows the middleware implementation described in the codebase analysis.

The `/admin` route group applies `auth` and `web`; custom `RoleHasMenu` is applied inside that group.

## File upload flow

Editor and resource file uploads generally follow these steps:

1. Blade submits a multipart request.
2. The controller verifies that the file exists.
3. The file is stored on the `public` disk under a feature-specific folder.
4. A relative storage path is saved in the database, or a full/public URL is returned for an editor.
5. Updates/deletes may remove old files.

Public URLs are commonly generated with `asset('storage/...')` or `url('storage/...')`.

## Blade composition

- Public layouts: `resources/views/frontend/layout/`
- Public partials: `resources/views/frontend/partials/` and `resources/views/frontend/casht_main_partials/`
- Admin layouts: `resources/views/layouts/`
- Feature views: resource and frontend view directories
- Shared components: `resources/views/components/`

A global view composer supplies `allowedMenus`. Additional composers supply categories, roles, and permissions to selected forms.

## DataTables flow

Admin index pages commonly follow this process:

1. the initial Blade page is rendered;
2. browser JavaScript sends an AJAX request to the same index URL;
3. `request()->ajax()` activates the JSON branch in the controller;
4. the controller queries Eloquent;
5. Yajra adds presentation and action columns;
6. JSON is returned;
7. the table script renders the records.

## Operational entry points

- `php artisan serve`;
- `npm run dev` or `npm run build`;
- `php artisan migrate`;
- `php artisan route:list`;
- `php artisan storage:link`;
- `php artisan test`.

Utility routes `/clear-cache` and `/ss` execute Artisan actions over HTTP. In production, they should be moved to CLI/deployment tooling or strongly protected.
