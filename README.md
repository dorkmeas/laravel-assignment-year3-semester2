# CampusDesk - Campus Service Request & Ticketing System

Centralized bilingual (Khmer / English) campus service management platform built with **Laravel 13** (compatible with PHP 8.3+ / 8.4+), Blade, Tailwind CSS, and MySQL.

## Roles

| Role | Purpose |
|------|---------|
| Super Admin | System governance, users, categories, reports |
| Admin | Daily operations, assign staff, close tickets |
| Staff | Process assigned tickets, upload resolution evidence |
| Student | Submit and track service requests with photos |

## Ticket lifecycle

`Submitted` → `Under Review` → `Assigned` → `In Progress` → `Resolved` → `Closed`

Transitions are validated server-side and recorded in history.

## Demo accounts

After seeding, password for all: **`password`**

- `superadmin@campusdesk.local`
- `admin@campusdesk.local`
- `staff@campusdesk.local`
- `student@campusdesk.local`

## Requirements

- PHP 8.3+ (8.4 recommended for latest Laravel 13 lock file)
- Composer 2
- Node.js 18+ and npm
- MySQL 8+ (or MariaDB)
- Extensions: pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, json, fileinfo, gd or imagick

## Quick install

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000` and log in with a demo account.

Default UI language is **Khmer** (`km`). Switch via the language control in the header.

## Security notes

- Role checks are enforced with middleware and policies (not only UI).
- Attachments are stored on the local disk and served only after authorization.
- Passwords are hashed; never commit a real `.env`.

## Known environment limitation (build host)

The automated build host used for packaging lacked PHP extensions (mbstring, dom, PDO drivers) and PHP 8.4. Therefore automated `php artisan test` and live migrate were **not executed** on that host. Run install and tests on a proper local/dev machine as documented above.
