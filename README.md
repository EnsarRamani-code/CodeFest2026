# FixMyBlock

FixMyBlock is a Laravel web app for reporting neighborhood issues, reviewing them before publication, tracking work, and rewarding verified community contributions. It includes a public map, an admin-only community overview, administration tools, support reviews, account settings, and a small credit redemption catalog.

This guide describes the code currently in this repository. It is a local/demo application: it does not automatically discover every real-world problem, dispatch municipal crews, transfer money, or issue vouchers. Reports and locations come from users and seeded demo data.

## Contents

- [Technology and layout](#technology-and-layout)
- [Run the application](#run-the-application)
- [Application flow](#application-flow)
- [Roles and permissions](#roles-and-permissions)
- [Reports, work updates, and rewards](#reports-work-updates-and-rewards)
- [Accounts, support, and audit history](#accounts-support-and-audit-history)
- [Database reference](#database-reference)
- [Routes](#routes)
- [Code map](#code-map)
- [Frontend, map, and accessibility](#frontend-map-and-accessibility)
- [Security and privacy notes](#security-and-privacy-notes)
- [Maintenance and troubleshooting](#maintenance-and-troubleshooting)

## Technology and layout

- **Server:** PHP 8.1 or newer and Laravel 10 (`composer.json` allows Laravel `^10.10`).
- **Database:** Laravel's configured database connection. The local `.env` in this setup uses MySQL through XAMPP; the actual database name and credentials come from `.env`, which is intentionally not documented or committed here.
- **Views:** Laravel Blade templates in `resources/views`.
- **Client code:** application CSS and JavaScript under `public/css`, `public/js`, `resources/css`, and `resources/js`.
- **Build tools:** Vite 5 and Laravel Vite Plugin. The dashboard's public CSS/JS files are served directly, so they do not need to be built to view those pages.
- **Map:** Leaflet with OpenStreetMap tiles. The app can request browser geolocation after the visitor chooses a location action and permission is granted. Links can open a coordinate in Google Maps; the app does not use a Google Maps API key.

The usual request path is:

1. A route in `routes/web.php` selects middleware and a controller action.
2. Middleware checks sign-in, verified email, and role access where required.
3. A controller validates input, reads or updates Eloquent models, and passes data to a Blade view.
4. Blade renders the page; JavaScript adds interactive behavior and CSS controls layout, colors, focus states, and responsive behavior.
5. Eloquent persists application data in the configured database. Uploaded images are stored on Laravel's configured filesystem, normally `storage/app/public`, and exposed through `public/storage`.

## Run the application

### Docker (recommended for a consistent local demo)

Install Docker Desktop, clone the repository, then run from the project directory:

```sh
docker compose up --build
```

Open <http://localhost:8000>. Docker starts the Laravel app and MariaDB. On the first start, MariaDB imports `SQL/codefest.sql`, which is the project's shared starting database snapshot. The matching report images from `storage/app/public/reports` are included under `docker/seed-uploads` and copied into a persistent upload volume. The app applies any migrations after the database is ready.

The named Docker volumes preserve database changes and uploaded files across restarts on that laptop. To recreate the same starting data on a different laptop, clone/pull the same repository and start Docker there; each laptop gets its own copy. This setup does not synchronize later edits between laptops. To intentionally reset the local database and uploads to the committed starting snapshot, run `docker compose down -v` and then `docker compose up --build` (this deletes local Docker database and upload changes).

The SQL file is only imported when the database volume is first created. If you update `SQL/codefest.sql`, reset the database volume before expecting Docker to import the new snapshot. The database credentials and fallback application key in `docker-compose.yml` are for local development only; do not expose this stack to the internet or reuse those credentials in deployment.

To stop the containers without deleting their data, press Ctrl+C or run `docker compose down`.

### Requirements

- PHP 8.1+, Composer, and a database supported by the selected Laravel connection.
- For the included Windows/XAMPP setup: start Apache and MySQL, then create the database named in `.env` using phpMyAdmin if it does not exist.
- Node.js and npm are only needed if you edit or build Vite-managed assets.
- An internet connection is needed for remote map tiles and any externally hosted fonts or product images.

### Install and start

From the project directory:

```powershell
composer install
Copy-Item .env.example .env   # only when .env does not already exist
php artisan key:generate      # only for a new local environment
```

Set `APP_URL`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match the local setup. Configure `MAIL_*` values for email verification, password-reset messages, and email two-factor codes. A local mail catcher can be used during development; a real SMTP account is needed for delivery outside the machine.

Then run:

```powershell
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`. `/` is the public introduction page and links to the map. `/map` is available to guests and members. `/dashboard` is the Community Overview and requires a signed-in, verified admin or superadmin; other signed-in visitors are sent back to the map. If using an Apache virtual host instead of `artisan serve`, point its document root at the project's `public` directory.

Optional frontend build:

```powershell
npm install
npm run dev      # local Vite development server
npm run build    # production assets in public/build
```

Do not commit `.env`, mail credentials, generated logs, uploaded private files, or database credentials.

### Seed data

`DatabaseSeeder` creates four reserved `.test` demo accounts and sample Prizren reports; it also calls `KosovoCityReportsSeeder`. A separate `RealisticPrizrenReportsSeeder` is available for realistic Prizren report examples. The seeded demo accounts use the shared local password `fixmyblock-demo-2026`; these accounts and this password are for local demonstrations only. Do not reuse them in a deployed environment. Demo addresses end in `.test` and are not real email inboxes.

Seeding is designed to be repeatable for the included demo content. It removes an older orphaned Budapest sample set while preserving member-submitted reports and reports retained after account deletion.

## Application flow

### Public and member pages

- **Home (`/`)** shows the public introduction and approved report/reward counts. The map illustration links to the map.
- **Map (`/map`)** displays approved reports and provides location, filter, details, and report entry points. It is the main landing view after sign-in.
- **Community Overview (`/dashboard`)** is admin-only and shows approved-report totals, status trends, week-over-week resolution snapshots, and the community map/report list.
- **Create report (`/reports/create`)** is available to signed-in, verified users. A report includes a required photo, issue details, category, and location coordinates/address.
- **My reports (`/my-reports`)** lists the signed-in user's reports and their moderation/current status.
- **Account (`/account`)** manages profile details, password, location-history preference, email two-factor preference, account deletion, and support conversations or requests.
- **Shop (`/shop`)** lists available credit rewards and the user's redemption history.

### Roles

Role checks are enforced on the server. Hiding a button in the browser is not the access-control mechanism.

| Role | Main access |
| --- | --- |
| Guest | Home and public map; sign-in, registration, verification, and password-recovery pages. |
| Member | Map, dashboard, own reports, report submission, resolution suggestions, account settings, support requests, and shop. |
| Admin | Admin dashboard, the Community Overview, report moderation, resolution and work-update review, shop-order handling, account management, support-change approval, and database page. |
| Superadmin | Admin capabilities plus elevated role management and protected-account rules. The account is represented separately by `is_superadmin`. |
| Support agent | Support inbox, ticket review, messages, pinned audit events, and narrowly scoped requests for permitted account changes. |
| Work administrator | Field-work page for submitting a report's work status and photo evidence. |

The account model exposes `hasAdminAccess()`, `hasSupportAccess()`, and `hasWorkAdminAccess()`. The superadmin flag grants the corresponding staff access checks. Admin, support, and work roles are stored as flags on `users`; role-changing actions validate who may grant or remove those flags. The first account may be bootstrapped as superadmin by the registration logic on a fresh installation; inspect `AuthController` before changing that bootstrap rule.

## Reports, work updates, and rewards

### Report lifecycle

1. A verified member submits a photo and issue details. The report begins with `review_status = pending`, so it is not shown on the public map.
2. An admin reviews the report and approves or rejects it. Rejections can include a moderation note. Approved reports become visible and begin with status `Reported`.
3. Status events are stored in `report_status_histories`. This event history is the source for the seven-day status chart and for reconstructing a report's state at a past date.
4. Similarity checks in report submission help avoid duplicate open reports. They are an application-level check, not an automated guarantee that duplicates can never occur.

`review_status` describes moderation (`pending`, `approved`, or `rejected`). `status` describes the public issue state (normally `Reported`, `In progress`, or `Resolved`). These are separate fields with different meanings.

### Resolution and work evidence

- A member chooses an existing approved report and submits a resolution claim with a photo. A report can have only one pending resolution suggestion at a time.
- An admin reviews a claim. Approval marks the report `Resolved`, records the status-history event, and awards the eligible contributor 10 credits. Rejection records the review and does not award credits.
- A work administrator selects an eligible report and posts an in-progress or completed update with a photo. The submission records a timestamp and waits for admin review; approved work updates can provide the map's before/after status and photo.
- A second report-status history event is recorded for approved changes, which is why chart data is based on recorded events rather than counting today's status as if it had always been true.

### Credit shop

- A moderator-approved genuine report and a moderator-approved resolution each award 10 credits under the current rules.
- The displayed exchange rate is 150 credits per €1 of listed reward value.
- A redemption creates a `shop_orders` request and deducts credits. An admin fulfills or rejects it; rejection refunds the credits.
- The shop is a tracking/demo workflow. It does not make payments, contact stores, or automatically deliver a gift card. Product photos and links may point to external store pages.

### Dashboard data

- The status trend counts status-history events over the last seven calendar days.
- The resolution comparison looks at reports created during the selected last-week and current-week windows, then reconstructs each report's status at each window's cutoff. It displays totals, resolved amounts, percentages, and percentage-point change.
- The charts use approved reports and persisted history. They are not lifetime percentages mislabeled as weekly values.

## Accounts, support, and audit history

### Authentication and recovery

- Registration and sign-in use Laravel authentication with request throttling.
- New accounts require email verification before protected reporting and staff workflows.
- Optional email two-factor authentication sends a short-lived challenge after password sign-in. Mail transport must work for codes to arrive.
- Password recovery uses Laravel's password broker and configured mail transport. The reset link is emailed; it cannot work end-to-end without valid mail settings and an accessible callback URL. Local SMTP misconfiguration can cause delivery delays or timeouts.
- Profile, email, password, and account deletion actions are handled by `AccountController`; account deletion behavior is centralized in `AccountDeletionService`.

### Support reviews

- Members can contact support and view/reply to messages in an account page conversation.
- Support staff review tickets on a separate page. A ticket can be claimed for one reviewer at a time; the review includes account details, pinned evidence, and categorized activity history.
- Support staff can propose only the allowed account fields (currently name, email, and location) as a before/after change. The member accepts or denies the proposal. Accepted requests go to the admin review queue; an admin can approve or reject them.
- A support password-change request asks the account holder to choose the new password themselves. Support staff do not see or set the member's new password.
- A support alert can flag unusual login context, such as a new device or location, for human review. It is an indicator from recorded request metadata, not proof that an account is compromised.

### Recorded history and location

`ActivityLogger` records model create, update, and delete events for the watched application models. Entries can include actor ID, subject table and ID, field-level before/after data, timestamp, request IP, user agent, and a submitted geographic location. Passwords, tokens, and secrets are redacted before change data is stored. Laravel's normal `created_at` and `updated_at` timestamps also exist on timestamped records.

When location tracking is enabled in account settings (enabled by default in the current signup/settings flow), the browser may ask for location permission and send a location when account creation or a login is recorded. Login location capture depends on the browser granting permission and on client-side code running. The user-facing explanation says support reviews this location only if account recovery/security review is needed. Location is sensitive: keep database access and support access restricted, and set a retention policy before operating this as a real public service.

The admin database page is a protected view of selected tables, with table selection, a table search, linked-user search, and pagination. It is not a general-purpose SQL console. The linked-user search resolves the associated actor/owner ID for supported tables; activity history uses the actor ID.

## Database reference

Migrations in `database/migrations` are the schema history. The core application tables are:

| Table | Purpose |
| --- | --- |
| `users` | Member identity, role flags, profile/location settings, email verification, two-factor settings, and credit balance. |
| `reports` | Issue title/description, category, address and coordinates, reporter, photo path, public status, moderation status/reviewer/note, and timestamps. |
| `report_status_histories` | Timestamped status events used for chart trends and historical snapshots. |
| `resolution_claims` | Member resolution suggestions, evidence photo, review state, and reviewer details. |
| `work_status_updates` | Work administrator's proposed in-progress/completed status, evidence photo, submitter, and admin review. |
| `credit_transactions` | Credit awards, deductions, and refunds with source references. |
| `shop_items` | Reward catalog entries, credit prices, availability, and optional store/product metadata. |
| `shop_orders` | Member redemption requests and fulfillment/rejection status. |
| `activity_logs` | Account/application event history, actor, affected record, change data, IP, user agent, and location metadata. |
| `support_tickets` | Member support request, status, assignment/reviewer information, and ticket metadata. |
| `support_ticket_messages` | Conversation messages for a support ticket. |
| `support_review_pins` | Evidence/activity items pinned during a support review. |
| `support_change_requests` | Proposed profile-field changes and member/admin decisions. |
| `support_password_change_requests` | Password reset/change requests that the member must complete. |
| `password_reset_tokens` | Laravel password-reset tokens keyed by email. |
| `personal_access_tokens` | Laravel Sanctum API tokens. |
| `failed_jobs` | Failed Laravel queue jobs if a queue driver is used. |
| `migrations` | Laravel's record of applied schema migrations. |

`DatabaseSeeder` seeds demo accounts, sample reward items, and calls the Kosovo city report seeder. `KosovoCityReportsSeeder` adds reports for the supported Kosovo cities. `RealisticPrizrenReportsSeeder` supplies additional realistic Prizren examples. `UserFactory` is for generated users in local development/tests.

## Routes

The main route definitions are in `routes/web.php`. Laravel's route list is the definitive source (`php artisan route:list`).

| Route group | Examples | Access |
| --- | --- | --- |
| Public | `GET /`, `GET /map` | Guest or signed-in visitor. |
| Guest auth | `GET/POST /login`, `GET/POST /register`, `/password/*` | Signed-out visitors; login/register/reset submissions are throttled. |
| Email verification | `/email/verify`, signed `/email/verify/{id}/{hash}` | Signed-in account. |
| Account/member | `/account`, `/my-reports`, `/shop`, `/reports/create`, `/reports`, `/reports/{report}/resolution-claims/*` | Signed-in and, for reporting workflows, verified account. |
| Admin | `/dashboard`, `/admin/*`, including `/admin/database` | Authenticated, verified admin or superadmin. |
| Support | `/support/*` | Authenticated, verified support agent or superadmin. |
| Work admin | `/work-admin/*` | Authenticated, verified work administrator or superadmin. |
| Two factor | `/two-factor/challenge` | Pending authentication challenge session. |

State-changing routes use POST/PATCH/DELETE and the web middleware's CSRF protection. Sensitive actions are rate limited where declared in the route file.

## Code map

### HTTP layer

- `routes/web.php` — browser routes, route names, throttles, and middleware groups.
- `routes/api.php`, `routes/channels.php`, `routes/console.php` — Laravel API, broadcast-channel, and console route entry points.
- `app/Http/Kernel.php` — global middleware, web/API stacks, and aliases such as `admin`, `support`, and `work-admin`.
- `app/Http/Middleware/EnsureAdmin.php` — server-side admin gate.
- `app/Http/Middleware/EnsureSupportAccess.php` — support role gate.
- `app/Http/Middleware/EnsureWorkAdministrator.php` — field-work role gate.
- `app/Http/Middleware/Authenticate.php`, `RedirectIfAuthenticated.php`, `VerifyCsrfToken.php`, `ValidateSignature.php`, `TrimStrings.php`, `EncryptCookies.php`, `PreventRequestsDuringMaintenance.php`, `TrustHosts.php`, and `TrustProxies.php` — Laravel web request handling.

### Controllers

- `HomeController` — public home counts and landing page data.
- `DashboardController` — approved reports, map data, filters, daily status trend, and week comparison.
- `AuthController`, `VerificationController`, `PasswordResetController`, and `TwoFactorController` — registration, login/logout, email verification, password reset, and email 2FA.
- `ReportController`, `MyReportsController`, and `ResolutionClaimController` — create reports, list the current member's reports, and submit resolution evidence.
- `AdminController` — moderation, account roles/edits/deletion, support-change review, resolution/work review, shop fulfillment, and stale resolved-report cleanup.
- `AdminDatabaseController` — table registry and protected database browsing/search.
- `SupportController` — support queue, ticket assignment/review, messages, pins, and change/password proposals.
- `WorkAdministratorController` — work-update submission and available report selection.
- `AccountController` — own profile/security settings, location capture, account support responses, and deletion.
- `ShopController` — catalog and redemption requests.
- `Controller` — shared Laravel controller base.

### Models and services

Models under `app/Models` map to the tables above and define casts, relationships, and helper methods: `User`, `Report`, `ReportStatusHistory`, `ResolutionClaim`, `WorkStatusUpdate`, `CreditTransaction`, `ShopItem`, `ShopOrder`, `ActivityLog`, `SupportTicket`, `SupportTicketMessage`, `SupportReviewPin`, `SupportChangeRequest`, and `SupportPasswordChangeRequest`.

- `ActivityLogger` captures watched model changes and sanitizes sensitive values.
- `AccountDeletionService` coordinates deletion/anonymization rules so public report history can remain while private account data is removed.
- `PasswordChangeAuditor` records password-change-related context without storing the password itself.
- `TwoFactorLoginCode` is the email notification for a login challenge.

### Views and browser assets

- `resources/views/home.blade.php`, `welcome.blade.php`, `dashboard.blade.php`, and `map/index.blade.php` — landing page, fallback welcome page, admin-only Community Overview, and map-only view.
- `resources/views/auth/*` — login, registration, email verification, password reset, and 2FA pages.
- `resources/views/reports/*` — report form, member report list, and resolution evidence form.
- `resources/views/admin/*` — admin dashboard, user edit page, support-change queue, and standalone database page.
- `resources/views/support/*` — support queue and separate review page.
- `resources/views/work-admin/index.blade.php` — field-work reporting page.
- `resources/views/account/settings.blade.php`, `shop/index.blade.php`, and `partials/*` — account settings, rewards, confirmations, and location capture.
- `public/js/dashboard.js` and `public/css/dashboard.css` — map/dashboard behavior and styling.
- `public/js/theme.js` — persisted theme, content-size control, and movable settings control.
- `public/js/admin-action-confirm.js` and its Blade partial — confirmation dialogs for sensitive admin actions.
- `public/js/work-admin.js` — report picker and work-update UI.
- `resources/js/app.js`, `resources/js/bootstrap.js`, `resources/js/theme.js`, and `resources/css/app.css` — Vite-managed app bootstrap and shared styles.

### Framework configuration and data setup

- `config/*.php` — application, authentication, database, filesystem, mail, session, queue, cache, view, and service configuration.
- `bootstrap/app.php`, `app/Providers/*`, and `app/Exceptions/Handler.php` — Laravel bootstrapping, providers, route setup, authorization/event registration, and exception handling.
- `database/migrations/*` — ordered schema changes.
- `database/seeders/*` and `database/factories/UserFactory.php` — repeatable demo data and factory support.
- `composer.json` — PHP dependencies and autoloading.
- `package.json` and `vite.config.js` — JavaScript build dependencies and Vite entry points.
- `.editorconfig` — shared indentation, line-ending, and final-newline rules.

## Frontend, map, and accessibility

- The map displays stored, approved report coordinates. It cannot detect all issues in an area by itself; users must submit issues or the project must seed them.
- Browser geolocation requires a secure context (HTTPS, or localhost) and permission. If permission is denied, the map remains usable with its report coordinates and manual map controls.
- Map tiles are served by OpenStreetMap infrastructure and therefore need network access and compliance with the tile provider's usage rules. Google Maps links are coordinate URLs, not an embedded Google Maps API integration.
- Status is conveyed using text and color, and map report details have a companion report list. Controls should remain keyboard accessible with visible focus indicators; reduced-motion preferences are supported in CSS.
- The UI supports light and dark themes and a persisted content-size control. Preference storage is browser-local, so it may not carry between browsers/devices.
- Responsive layouts include a collapsible sidebar/navigation for small screens, scrollable report and history lists, and mobile-friendly dialogs/forms.

## Security and privacy notes

- Keep `APP_DEBUG=false` outside local development and use a strong, unique `APP_KEY`.
- Use HTTPS for a public deployment, configure trusted proxies correctly, set restrictive database credentials, and protect uploaded-file storage.
- Admin, support, and work routes use server middleware. Continue validating authorization in controller actions for object ownership and every state change.
- CSRF tokens protect browser form submissions. Email verification uses signed URLs and throttling; login, registration, password reset, and high-volume write endpoints have route throttles.
- Audit logs can contain personal profile changes, IP addresses, user-agent strings, and location data. Restrict database/support access, disclose data collection, choose a retention schedule, and do not expose these records in public views.
- Never put a plaintext password, reset token, mail credential, or API secret into logs, seed data intended for production, screenshots, or this README.
- The demo role bootstrap, sample accounts, user-contributed reports, and example store links require production review before public deployment.

## Maintenance and troubleshooting

- Inspect routes: `php artisan route:list`.
- Inspect migrations: `php artisan migrate:status`.
- Clear compiled views after template changes: `php artisan view:clear`.
- If uploaded images are missing, check filesystem settings, write permissions under `storage`, and run `php artisan storage:link`.
- If verification, password-reset, or 2FA email does not arrive, verify `MAIL_*` settings, the mail service credentials, `APP_URL`, and the recipient inbox. A browser timeout usually indicates a slow or unreachable mail transport, not a successful delivery.
- If map tiles are blank, check network access, browser console errors, and the Leaflet/OpenStreetMap asset requests.
- Use `php artisan migrate --seed` only in a local/demo database when sample content is wanted. Back up any valuable database before changing or reseeding it.

The repository's `tests/` directory contains automated checks. Run the project's configured test suite with `php artisan test` when you explicitly want to verify a code change.
