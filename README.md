# Pharos Agency

Website and admin panel for an Egyptian travel agency. Visitors browse trips, activities and destinations in English or Arabic and send booking requests; staff follow them up from the admin panel. No online payment is taken: every booking is a request that the sales team confirms by email, phone or WhatsApp.

"Pharos" is a working name. The brand name, logo, favicon and colours are set in **Admin → Settings → Brand**, so the site can be renamed without code changes.

## Stack

Laravel 13 · PHP 8.4 · Filament 4 · Blade, Tailwind 4 and Alpine · MySQL 8 · Spatie Media Library, Permission, Settings, Translatable, Activity Log, Sitemap, Honeypot · Pest

## Getting started

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# set DB_* and MAIL_* in .env, and ADMIN_EMAIL for the first super admin
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

`migrate --seed` loads roles, the catalog (12 trips, activities, 8 destinations), homepage content and pages, and some demo bookings and reviews. Leave out the demo data in production:

```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=CatalogSeeder
php artisan db:seed --class=ContentSeeder
```

If `ADMIN_PASSWORD` is empty, the seeder generates a strong password and prints it once.

- Site: `/` in English, `/ar` in Arabic (right to left)
- Admin: `/admin`

Run a queue worker (`php artisan queue:work`) so that confirmation emails and staff alerts are sent.

## Staff roles

| Role | Can do |
|---|---|
| Super admin | Everything, including staff accounts and site settings |
| Manager | All sales, catalog, reviews and content; can view settings but not change them |
| Sales agent | Bookings, trip requests and inquiries that are unassigned or assigned to them; can view the catalog |
| Content editor | Trips, activities, destinations, categories, reviews, homepage, pages, gallery, team |

Every change to a booking, request or inquiry is recorded in its history with the staff member who made it.

## Protection on public forms

- CSRF tokens on every form.
- A honeypot field and a minimum time to fill in the form.
- Rate limits: 5 submissions a minute per IP address and 20 a day per email address.
- Server-side validation, with messages in the visitor's language.
- Rich text entered by staff is sanitised before display.
- Uploads accept images only, with a size limit.

## Search engines

Pages are marked `noindex` and `robots.txt` blocks crawlers until both of these hold:
- `APP_ENV=production`
- **Settings → SEO → Allow search engines** is switched on

`/sitemap.xml` lists every published page in both languages.

## Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database. They cover:
- Public pages in both languages.
- Catalog filters.
- Every public form, including validation, honeypot and rate limits.
- Notifications.
- The sitemap and robots.txt.
- Structured data.
- Admin access for each role.
- The sales workflow.

## Content to confirm before launch

The seeded content is realistic but not verified. The agency should replace or confirm:
- The About page facts: years in business, number of guides, languages.
- The privacy policy and terms.
- The tourism licence number.
- Contact details and the WhatsApp number.
- Trip prices.
