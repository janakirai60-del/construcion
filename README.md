# Mandala Construction

A professional construction company website built with **Laravel 13, MySQL, Blade, Tailwind CSS v4, Bootstrap 5 and Vite**.
Design system: premium **navy blue `#172D3D`**, **gold `#D99A36`**, and **white**. The homepage (`/`) is a dedicated Bootstrap 5 build (`layouts/bootstrap.blade.php`, `resources/css/homepage.scss`, `resources/js/homepage.js`) that loads Bootstrap independently from the Tailwind pages.

## Pages

| Page | URL | Description |
|---|---|---|
| Home | `/` | Hero, animated stats, services, featured projects, process, testimonial slider, team, gallery preview, CTA |
| About | `/about` | Company story, values, milestone timeline, leadership team |
| Services | `/services` · `/services/{slug}` | Six services with individual detail pages and feature lists |
| Projects | `/projects` · `/projects/{slug}` | Filterable portfolio with detail pages (facts panel, gallery, related work) |
| Gallery | `/gallery` | Category-filterable image gallery |
| Team | `/team` | Leadership and specialist team profiles |
| Blog | `/blog` · `/blog/{slug}` | Filterable articles with detail pages, author cards and related posts |
| Contact | `/contact` | Validated contact form (throttled, stored in database) |
| Get a Quote | `/quote` | Quote request form with service, budget, location and start date (throttled, stored in database) |
| Admin | `/admin` | Login-protected panel: dashboard, contact messages, quote requests with status workflow |

## Project Structure

```
mandala-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/        ← Backend: Home, Page, Contact, Quote
│   │   │   └── Admin/          ← Auth, Dashboard, Messages, QuoteRequests
│   │   ├── Middleware/         ← SecurityHeaders (CSP, HSTS, X-Frame-Options…)
│   │   └── Requests/           ← FormRequests: validated Contact & Quote input
│   ├── Models/                 ← Service, Project, Testimonial, TeamMember,
│   │                             GalleryImage, ContactMessage, QuoteRequest, User
│   └── Providers/              ← View composer supplies footer services
├── config/
│   └── mandala.php             ← Company profile, contact info, stats, budgets (centralised)
├── database/
│   ├── migrations/             ← users + 7 business tables
│   └── seeders/                ← Services, Projects, Testimonials, Team, Gallery, Admin user
├── public/images/              ← Static image assets
├── resources/
│   ├── css/app.css             ← Tailwind v4 theme (navy/gold tokens) + component classes
│   ├── js/app.js               ← Mobile menu, counters, slider, filters, reveal animations
│   └── views/
│       ├── layouts/            ← app.blade.php (public) · admin.blade.php (panel)
│       ├── partials/           ← header (topbar + nav) · footer
│       ├── components/         ← section-heading, page-hero, service-card, project-card
│       ├── pages/              ← home, about, services/, projects/, gallery, contact, quote
│       └── admin/              ← login, dashboard, messages/, quotes/
├── routes/web.php              ← Named routes for the full site + admin
└── tests/Feature/WebsiteTest.php
```

## Database (MySQL)

Tables: `services`, `projects`, `testimonials`, `team_members`, `gallery_images`, `blog_posts`, `contact_messages`, `quote_requests` (+ Laravel's `users`, `sessions`, `cache`, `jobs`).

**Production / MySQL setup** (`.env.example` is pre-configured for MySQL):

```sql
CREATE DATABASE mandala_construction CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mandala_construction
DB_USERNAME=root
DB_PASSWORD=
```

> Note: this development machine has no MySQL server installed, so the local `.env` currently uses SQLite (`database/database.sqlite`) so the site runs immediately. All migrations and seeders are database-agnostic — switch the block above to MySQL, then run `php artisan migrate:fresh --seed`.

## Installation

Requirements: PHP 8.3+, Composer, Node.js 18+.

```bash
cd mandala-app
composer install
npm install
cp .env.example .env        # then set DB_* for MySQL (see above) and APP_KEY
php artisan key:generate
php artisan migrate --seed  # creates tables + demo content + admin user
npm run build               # or: npm run dev
php artisan serve           # http://localhost:8000
```

Local SQLite shortcut (no MySQL installed): set `DB_CONNECTION=sqlite`, run `touch database/database.sqlite`, then `php artisan migrate:fresh --seed`.

Run the test suite:

```bash
php artisan test
```

## Admin Access

- URL: `/admin/login`
- Email: `admin@mandalaconstruction.com`
- Password: value of `ADMIN_PASSWORD` in `.env` (seeded default: `Mandala@123`)

Change `ADMIN_PASSWORD` in `.env` **before** seeding in production, and never commit `.env`.

## Backend Architecture & RBAC

Controllers are organised by area — `app/Http/Controllers/Frontend/` (public site: Home, Page, Blog, Contact, Quote) and `app/Http/Controllers/Admin/` (Auth, Dashboard, Services, Projects, Blog, Users, Messages, Quotes). All write operations go through FormRequests (`app/Http/Requests/`, with an `Admin/` subset) and route-model binding by slug.

**Roles** (`users.role`, backed by the `App\Enums\UserRole` enum; enforced by the `role` middleware and `UserPolicy`):

| Role | Permissions |
|---|---|
| `super_admin` | Everything, including user management (seeded admin account) |
| `admin` | Services, projects, enquiries (messages/quotes); no user management |
| `editor` | Blog posts and dashboard only |

**Relationships:** `BlogPost → authorUser (User)`, `QuoteRequest → service (Service)`, `ContactMessage → handler (User)`, `Project → creator (User)` — all nullable foreign keys with `nullOnDelete`, set automatically by the admin/frontend controllers. The admin panel (`/admin`) provides full CRUD for services, projects and blog posts, user/role management (super-admin only, self-delete and last-super-admin guards included), plus message and quote handling. Unauthenticated admin access redirects to login; insufficient roles receive HTTP 403.

## Security

- Passwords hashed (bcrypt via Laravel's `hashed` cast); admin login throttled (5/min) with session regeneration
- Contact & quote forms validated by FormRequests and rate-limited (5/min per IP), CSRF-protected
- Security headers middleware: Content-Security-Policy, HSTS, `X-Frame-Options: DENY`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`
- All Blade output escaped by default; no secrets in code — credentials live only in `.env`

## Customising Content

- **Company details** (phone, email, address, stats, socials): `config/mandala.php`
- **Services / projects / team / testimonials / gallery**: edit the seeders in `database/seeders/` and re-run `php artisan migrate:fresh --seed`, or manage records directly in the database (the site reads everything from MySQL/SQLite at runtime — homepage, filters, footer service links and forms included)
- **Colours**: Tailwind theme tokens (`--color-navy`, `--color-gold`, …) in `resources/css/app.css`
