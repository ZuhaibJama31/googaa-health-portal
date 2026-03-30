# Googaa Health & Wellness — Laravel Portal

A full client + admin portal for a health and wellness centre.  
Built with **Laravel 11**, vanilla CSS (no Tailwind needed), and clean Blade templates.

---

## Stack

| Layer       | Choice                            |
|-------------|-----------------------------------|
| Framework   | Laravel 11                        |
| Auth        | Built-in Auth + custom middleware |
| Frontend    | Blade + DM Serif / DM Sans fonts  |
| Database    | MySQL (or PostgreSQL)             |
| Security    | RBAC, rate limiting, CSRF, audit  |

---

## Quick start

```bash
# 1. Create a new Laravel project
composer create-project laravel/laravel googaa-portal
cd googaa-portal

# 2. Copy all files from this package into the project
#    (replace routes/web.php, add app/Http/*, resources/views/*, public/*)

# 3. Configure your .env
cp .env.example .env
php artisan key:generate

# Edit .env:
DB_DATABASE=googaa_health
DB_USERNAME=root
DB_PASSWORD=yourpassword
APP_NAME="Googaa Health"

# 4. Run migrations
php artisan migrate

# 5. Seed with demo data (optional — create DatabaseSeeder)
php artisan db:seed

# 6. Register the role middleware in bootstrap/app.php
#    (Laravel 11 — add inside withMiddleware callback):
#
#    $middleware->alias(['role' => \App\Http\Middleware\CheckRole::class]);

# 7. Serve
php artisan serve
```

---

## Portal structure

```
/login                 → Login page (all users)
/register              → Client self-registration

/admin/dashboard       → Admin home — stats, today's schedule, client list
/admin/clients         → Full client management (CRUD)
/admin/appointments    → Appointment manager
/admin/programs        → Program creation & occupancy
/admin/staff           → Staff profiles
/admin/reports         → Analytics & exports
/admin/settings        → Centre settings

/client/dashboard      → Client home — score, next appt, program progress
/client/appointments   → Book & cancel appointments
/client/programs       → View & log current program
/client/health         → Health metrics tracker
/client/profile        → Personal details & password
/client/billing        → Invoices & payment history
```

---

## Database tables

| Table              | Purpose                              |
|--------------------|--------------------------------------|
| `users`            | All users — role column (admin/client)|
| `programs`         | Wellness programs                    |
| `client_programs`  | Client enrollment & progress         |
| `appointments`     | Bookings with status tracking        |
| `health_metrics`   | Weight, BP, sleep, HR logs           |
| `wellness_scores`  | Weekly scored breakdown              |
| `invoices`         | Billing & payments                   |
| `staff_profiles`   | Practitioner bios & specialisations  |
| `audit_logs`       | Full access/change audit trail       |

---

## Security implemented

- **RBAC** — `role:admin` / `role:client` middleware on every route group
- **Rate limiting** — 6 login attempts per minute before lockout
- **CSRF** — Laravel default CSRF on all POST/PUT/DELETE
- **Session** — regenerated on login, invalidated on logout
- **Inactive accounts** — blocked at login and middleware level
- **Audit log** — table ready; hook into model observers
- **Passwords** — bcrypt via Laravel's `password` cast

### Recommended additions (production)
```bash
# Roles & permissions (fine-grained)
composer require spatie/laravel-permission

# Activity logging
composer require spatie/laravel-activitylog

# Security headers
composer require bepsvpt/secure-headers

# Email 2FA / TOTP
composer require pragmarx/google2fa-laravel
```

---

## Design system

- **Palette**: Deep sage `#1C2B22` sidebar · Warm cream `#F5F3EE` bg · Accent green `#4E8B5F`
- **Fonts**: DM Serif Display (headings) + DM Sans (body) — loaded from Google Fonts
- **No build step** — pure CSS with custom properties; works without npm/Vite for the portal UI
- **Responsive** — sidebar collapses to a hamburger on mobile

---

## Licence
MIT — built for Googaa Health & Wellness Centre.
