# ICAN Dynamic Modules and Career Pages — Implementation Plan

Date: 2026-12-24

This is a planning document only. No application code has been changed.

## Approval and sequencing

Implementation should proceed in separately approved phases. After each phase:

1. Review the diff.
2. Run targeted tests and route checks.
3. Confirm no protected middleware/Fortify/routes are weakened.
4. Commit only after explicit approval if required by project policy.

## Phase A: Reproduce and capture evidence

- Record exact failing URL(s), status code, response body, exception, and log entry.
- Run `php artisan route:list --except-vendor`.
- Compare the result with [baseline-routes.txt](baseline-routes.txt): the baseline has 145 route entries, while the current runtime has 120 in the recorded check.
- Investigate the baseline-only 20 unique URIs, especially Fortify login/2FA routes, generator routes, and `/up`, rather than assuming they are still registered.
- Run `php artisan about`.
- Confirm database connection and required PHP extensions.
- Reproduce `/careers`, `/page/careers`, and each dynamic program URL.

Exit criteria: every reported failure has a reproducible status and root-cause log entry.

## Phase B: Decide dynamic-module source of truth

Determine whether course/program/instructor functionality should be:

1. Restored from an existing branch/archive, or
2. Rebuilt according to current database/UI requirements.

Do not create duplicate model/controller patterns before this decision.

Required decisions:

- Canonical models and table names.
- Program-to-course relationship.
- Course category and instructor relationships.
- Published/status fields.
- Single-course URL format.
- Whether instructor pages are in scope.

## Phase C: Model and database reconciliation

After approval:

- Add or restore only required models/migrations.
- Verify table/column names against migrations and database.
- Add relationships used by controllers/views.
- Add seed/demo data only if explicitly approved.
- Avoid speculative schema changes.

Exit criteria: `Course`, `CourseCategory`, and `Instructor` resolve and the module data queries execute.

## Phase D: Route wiring

After model/data reconciliation:

- Add explicit routes for the agreed course/program/instructor pages.
- Keep route names and existing frontend navigation conventions.
- Avoid catch-all universal-page routes shadowing explicit routes.
- Place explicit routes before catch-all keyword routes.
- Verify route names, parameter shapes, and controller methods.

Exit criteria: every navigation target resolves to an explicit route or a documented universal-page route.

## Phase E: Career route and universal-page repair

- Confirm canonical Career URL (`/careers` preferred or `/page/careers` preferred).
- Update only the navigation targets that are intentionally in scope.
- Ensure a matching active `UniversalPage` row exists, or route Career to a dedicated controller/view.
- Add data/seeding safeguards for required production pages.
- Verify `/careers` and `/page/careers` behavior based on the selected canonical URL.

Exit criteria: Career page has no 404 and no ambiguous duplicate routes/links.

## Phase F: Admin access and regression checks

- Preserve `auth`, CSRF, Fortify 2FA, and admin authorization.
- Document default development credentials separately and securely.
- Require credential rotation/change for non-local environments.
- Test unauthenticated `/admin` redirect.
- Test authorized login/dashboard/routes.
- Test protected module CRUD routes if in scope.

## Verification checklist

- `php artisan route:list --except-vendor`
- `php artisan test`
- `npm run build`
- Targeted HTTP status checks
- Storage/log review
- No missing model/view/table errors
- No protected-route regressions

## Explicitly excluded until approval

- Changing authentication or authorization.
- Removing or weakening middleware.
- Deleting/rewriting Fortify configuration.
- Broad route/controller refactoring.
- Renaming existing modules.
- Changing Blog, Event, Gallery, Partner, Announcement, or UniversalPage behavior outside the necessary Career/module repair.
