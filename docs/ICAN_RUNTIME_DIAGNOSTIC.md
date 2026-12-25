# ICAN Runtime and Route Diagnostic

Date: 2026-12-24

## Scope

This document records read-only investigation findings. It does not change application code, routes, database data, or credentials.

## Route inventory

The repository baseline snapshot [baseline-routes.txt](baseline-routes.txt) contains **145 route entries** (104 unique URI values). The current runtime `php artisan route:list --except-vendor` reports **120 routes** (84 unique URI values in the JSON route inventory). This is a baseline-versus-runtime **25-entry / 20-unique-URI difference** and must be investigated rather than assumed to be only formatting or vendor filtering.

Baseline-only URI values include:

- Generator routes: `api-generators`, `api-generators/create`, `generators`, `generators/create`, `generators/get-sidebar-menus/{index}`, `simple-generators`, `simple-generators/create`
- Fortify authentication/routes: `login`, `logout`, `two-factor-challenge`, `user/confirm-password`, `user/confirmed-password-status`, `user/confirmed-two-factor-authentication`, `user/password`, `user/profile-information`, `user/two-factor-authentication`, `user/two-factor-qr-code`, `user/two-factor-recovery-codes`, `user/two-factor-secret-key`
- Health route: `up`

The registered current-runtime frontend routes include `/`, `/blogs`, `/blog/{slug}`, `/events`, `/events/{slug}`, `/contact`, `/admission`, `/employer`, `/partners`, `/announcements`, `/process-samples`, `/portals`, `/page/{slug}`, and `/{keyword}/{slug}`. Verify Fortify and generator route registration from the active environment/provider/bootstrap configuration before attributing the difference to stale baseline output.

The baseline snapshot and current runtime route sets are not interchangeable evidence: route counts may change due to package/provider registration, environment, caches, or route code changes.

The route inventory does not contain:

- `/careers`
- `/courses-list`
- `/courses-list/{slug}`
- German, English, IELTS, Japanese, Korean, or Finnish program routes
- Routes for instructor module pages

This means controller methods alone do not create accessible URLs. Laravel only exposes methods when a matching route exists.

## Dynamic course module diagnosis

[HomeController.php](../app/Http/Controllers/Frontend/HomeController.php) imports:

- `App\Models\Course`
- `App\Models\CourseCategory`
- `App\Models\Instructor`

The corresponding model files are absent from `app/Models/`; the repository currently contains no `Course.php`, `CourseCategory.php`, or `Instructor.php`.

[CourseController.php](../app/Http/Controllers/Frontend/CourseController.php) and [InstructorController.php](../app/Http/Controllers/Frontend/InstructorController.php) reference the same missing models. This is consistent with the IDE/PHP Language Server diagnostic shown in the supplied screenshot: `App\Models\Course` is undefined.

There are also no registered course/instructor routes in `routes/web.php`. A missing model is a static and runtime risk if one of these controllers is invoked, while missing routes means the module pages are not currently reachable at all.

## Career page diagnosis

The navigation has Career links to `/careers` or `/page/careers`. The local targeted checks returned:

- `/careers`: 404
- `/page/careers`: 404

There is no `/careers` route in `routes/web.php`. `/page/{slug}` exists, but the local `universal_pages` table currently contains zero rows, so `/page/careers` cannot resolve a page even though the route exists. Dynamic universal-page content must therefore be both registered in a route and present as an active row with matching slug/status.

## Page checks

Local targeted checks returned:

- `/`: 200 (homepage can take roughly 18 seconds on a cold first response)
- `/admission`: 200
- `/employer`: 200
- `/careers`: 404
- `/page/careers`: 404
- `/admin`: redirects to `/login`

The `/admin` redirect is expected unauthenticated behavior from the `auth` middleware.

## Database/environment observations

The current `.env` is configured for MySQL (`ican_db`) and local MySQL is reachable in this environment. Migration status is available and the application has migrated data. This is separate from the previous baseline environment findings and should not be overwritten by assumptions from that baseline.

## Admin credential evidence

`database/seeders/UserSeeder.php` creates:

- Email: `admin@example.com`
- Password stored as a bcrypt hash

The seeder source comment identifies the password as `password`. Bcrypt hashes are one-way and cannot normally be “decoded”; an input can be checked against the hash with `password_verify`. Local verification confirmed `password` matches the seeded hash, while `admin`, `123456`, and `Password` do not.

The hash is not a plaintext credential and should not be posted into public documentation or source-control issues. It is safe to document the test account in a restricted project runbook, with the default clearly labeled as development-only and requiring rotation.

## Likely primary causes

1. Dynamic course/program modules are incomplete: referenced models are absent, and routes/controllers are not fully wired.
2. Career links do not match an available route/data row, or `/careers` links are not routed.
3. Universal pages are route-capable but the local database has no career page rows.
4. Slow or failed responses can be infrastructure/database/runtime dependent; route/controller correctness alone does not establish environment health.
5. IDE “undefined” diagnostics can be separate from runtime 500s, but here they point to real missing model classes.

## Not established as faults

- It is not yet proven that every page has a 500 or route error; targeted checks show different outcomes.
- The supplied screenshot alone does not prove every dynamic method is currently called by a route.
- It is not yet possible to attribute all page failures to one root cause without per-page server logs and exact URLs/statuses.
- The 25-entry baseline/current route difference is not yet assigned to a specific cause; it requires active-route, provider/bootstrap, cache, and Git diff review.
