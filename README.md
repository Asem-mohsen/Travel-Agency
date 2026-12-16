# Pharos — Egypt Travel Agency Platform

A bilingual (English / Arabic) website and admin panel for an Egyptian travel agency. Visitors explore trips, activities and destinations and send booking requests; the sales team follows every request up from one inbox. There is no online payment: each booking is a request that staff confirm by email, phone or WhatsApp.

> "Pharos" is a working name. The brand name, logo, favicon and colours are set in **Admin → Settings → Brand**, so the agency can rebrand without touching code.

![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Filament 4](https://img.shields.io/badge/Filament-4-FDAE4B)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Tests](https://img.shields.io/badge/tests-110_passing-2ea44f)

---

## Features

### Public website
- **Two languages, one site:** English at `/`, Arabic at `/ar`, with a full right-to-left layout, Arabic typography and a language switch that keeps you on the same page.
- **Trips:** filter by destination, trip type, length and price, with shareable filter links, a grid or list view, and sorting by popularity, price, length or newest.
- **Trip pages:**
  - A day-by-day itinerary.
  - What's included and what isn't.
  - Fixed departures with seats left.
  - A booking request form that shows a live price estimate.
- **Activities:** balloon flights, diving, felucca sailing, cooking classes and more, each with its own page and booking form.
- **Destinations:** a page for each region with its trips and activities.
- **Plan Your Trip:** a 4-step tailor-made request (destinations, interests, dates and group size, budget and hotel level). It still works with JavaScript switched off.
- **Reviews:** guests can write a review; it appears only after staff approve it, and the rating summary counts approved reviews only.
- **Also:** an About page, a contact page with WhatsApp, a newsletter sign-up, a privacy policy, terms, and branded error pages in both languages.
- **Prices in Egyptian pounds:** "EGP 64,500" in English, "64,500 ج.م" in Arabic.

### Admin panel (`/admin`)
- **Dashboard:** this month's bookings, requests still waiting for a reply, a chart of bookings per month, and the latest requests.
- **Sales inbox:** bookings, trip requests and messages, with:
  - Statuses and owners.
  - Follow-up dates.
  - One-click email or WhatsApp reply.
  - A full change history recording who changed what.
- **Catalog:** trips (itinerary, inclusions, departures, photos, SEO fields, duplicate), activities, destinations and categories, all edited in English and Arabic side by side.
- **Content:** homepage sections, pages, gallery, team members and review moderation.
- **Settings:**
  - Brand: name, logo and colours.
  - Contact details and WhatsApp number.
  - Social links.
  - SEO and analytics.
- **Staff and roles:** four built-in roles; optional two-factor sign-in; password reset.

### Built in
- **SEO:**
  - Per-page titles and descriptions.
  - Canonical links and `hreflang` alternates between the two languages.
  - Open Graph tags.
  - Structured data for trips, breadcrumbs and the agency.
  - An `/sitemap.xml` covering both languages.
  - `robots.txt` that blocks search engines until you go live.
- **Accessibility:** a skip link, labelled form fields, visible keyboard focus, and contrast that meets WCAG AA.
- **Performance:** self-hosted fonts and lightweight inline illustrations; no page repeats the same database query.

---

## Tech stack

| Layer | Tools |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Admin | Filament 4 (Livewire 3) |
| Frontend | Blade, Tailwind CSS 4, Alpine.js, Vite |
| Database | MySQL 8 (SQLite works for local development) |
| Packages | Spatie Media Library, Permission, Settings, Translatable, Activity Log, Sitemap, Honeypot |
| Quality | Pest, Larastan, Laravel Pint |

---

## Getting started

Requirements: PHP 8.3+, Composer, Node 20+, and MySQL 8 (or SQLite).

```bash
git clone https://github.com/Asem-mohsen/Travel-Agency.git
cd Travel-Agency

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Set your database and mail settings in `.env`. Then set the first admin account:

```dotenv
ADMIN_EMAIL=admin@pharos.com
ADMIN_PASSWORD=          # leave empty to have a strong password generated and printed once
```

Create the database, load the sample content and start the app:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

- Website: http://localhost:8000 (Arabic: http://localhost:8000/ar)
- Admin: http://localhost:8000/admin, signing in with `ADMIN_EMAIL` / `ADMIN_PASSWORD`

Emails (booking confirmations and staff alerts) go through the queue, so keep a worker running:

```bash
php artisan queue:work
```

### Sample content

`migrate --seed` loads a realistic catalog:
- 12 trips, 12 activities and 8 destinations, all in English and Arabic.
- Homepage sections and pages.
- Some demo bookings and reviews, so the admin panel isn't empty.

For a production install, skip the demo bookings and reviews:

```bash
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=CatalogSeeder
php artisan db:seed --class=ContentSeeder
```

---

## Staff roles

| Role | Access |
|---|---|
| **Super admin** | Everything, including staff accounts and site settings |
| **Manager** | All sales, catalog, reviews and content; can view settings but not change them |
| **Sales agent** | Bookings, trip requests and messages that are unassigned or assigned to them; can view the catalog |
| **Content editor** | Trips, activities, destinations, categories, reviews, homepage, pages, gallery and team |

---

## Security

- **Admin sign-in:**
  - The panel is open only to active staff with a role.
  - Two-factor sign-in can be required (`ADMIN_MFA_REQUIRED`).
  - Failed login attempts are rate-limited.
- **Permissions:** every admin screen and action is checked against the user's role.
- **Public forms:**
  - CSRF protection.
  - A honeypot field and a minimum time to fill in the form.
  - Rate limits: 5 submissions a minute per IP address and 20 a day per email address.
  - Server-side validation, with messages in the visitor's language.
- **Content safety:**
  - Rich text entered by staff is sanitised before it is shown.
  - Uploads accept images only, with size limits.
- **Headers:** `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` and `Permissions-Policy`, plus HSTS over HTTPS.

---

## Deploying to production

In `.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true
ADMIN_MFA_REQUIRED=true
QUEUE_CONNECTION=database
```

Then run:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Also:
- Keep `php artisan queue:work` running under Supervisor or systemd.
- When the site is ready for Google, switch on **Settings → SEO → Allow search engines**. Until then every page is `noindex` and `robots.txt` blocks crawlers.

---

## Branches

| Branch | Purpose |
|---|---|
| `development` | Day-to-day work. Open pull requests into this branch. |
| `main` | Reviewed, stable code. Merge `development` into it when a set of changes is ready. |
| `production` | What is live. Merge `main` into it to release. |

---

## Tests

```bash
php artisan test              # 110 tests, in-memory SQLite
vendor/bin/phpstan analyse    # static analysis (Larastan)
vendor/bin/pint               # code style
```

The tests cover:
- Every public page in both languages.
- Catalog filters and sorting.
- All public forms: validation, honeypot, rate limits and notifications.
- The sitemap, robots.txt and structured data.
- Admin access for each role.
- The sales workflow.

---

## Project layout

```
app/
  Filament/        Admin panel: resources, settings pages, dashboard widgets
  Http/            Site controllers, form requests, locale and security middleware
  Models/          Trip, Activity, Destination, Booking, TripRequest, Review, …
  Queries/         Catalog filtering for trips and activities
  Services/        Booking, trip request, inquiry, review and newsletter logic
  Settings/        Brand, contact, social and SEO settings
resources/views/
  site/            Public pages
  components/      Cards, fields, gallery, breadcrumbs, illustrations
lang/en, lang/ar   All interface text in both languages
database/seeders/  Roles, admin user, catalog and content
tests/             Pest feature and unit tests
```

---

## Before launch

The sample content is realistic but not verified. The agency should replace or confirm:
- The About page facts: years in business, number of guides, languages.
- The privacy policy and terms.
- The tourism licence number.
- Contact details and the WhatsApp number.
- Trip and activity prices.
- Photos: until real ones are uploaded, the site shows illustrations.

---

Built by **Pyraven Software Solutions**.
