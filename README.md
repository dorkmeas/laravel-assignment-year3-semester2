# CampusDesk — Campus Service Request & Ticketing System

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
cp .env.example .env
# Edit DB_* settings in .env
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan storage:link   # optional if using public disk
php artisan serve
```

Open `http://127.0.0.1:8000` and log in with a demo account.

Default UI language is **Khmer** (`km`). Switch via the language control in the header.

## Documentation

See the `docs/` folder:

- [INSTALLATION.md](docs/INSTALLATION.md)
- [USER_GUIDE.md](docs/USER_GUIDE.md)
- [ARCHITECTURE.md](docs/ARCHITECTURE.md)
- [DATABASE_ERD.md](docs/DATABASE_ERD.md)
- [GIT_WORKFLOW.md](docs/GIT_WORKFLOW.md)
- [LOCALIZATION.md](docs/LOCALIZATION.md)
- [TESTING.md](docs/TESTING.md)
- [CONTRIBUTING.md](docs/CONTRIBUTING.md)

## Team structure (five members)

1. **Member 1** — Backend foundation, migrations, models, auth, middleware, core services  
2. **Member 2** — Student module  
3. **Member 3** — Staff module  
4. **Member 4** — Shared UI, layouts, language switcher, docs  
5. **Member 5** — Super Admin, categories, users, reporting & CSV export  

## Packages

This delivery includes six archives:

1. `CampusDesk_Member_1_Backend_Lead.zip`
2. `CampusDesk_Member_2_Student_Module.zip`
3. `CampusDesk_Member_3_Staff_Module.zip`
4. `CampusDesk_Member_4_UIUX_QA_Docs.zip`
5. `CampusDesk_Member_5_SuperAdmin_Reporting.zip`
6. `CampusDesk_Final_Complete_Project.zip`

## Security notes

- Role checks are enforced with middleware and policies (not only UI).
- Attachments are stored on the local disk and served only after authorization.
- Passwords are hashed; never commit a real `.env`.

## Known environment limitation (build host)

The automated build host used for packaging lacked PHP extensions (mbstring, dom, PDO drivers) and PHP 8.4. Therefore automated `php artisan test` and live migrate were **not executed** on that host. Run install and tests on a proper local/dev machine as documented above.
