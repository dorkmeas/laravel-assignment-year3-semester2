# Installation Guide — CampusDesk

## 1. Prerequisites

- PHP 8.3 or 8.4 with extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- Composer 2.x
- Node.js 18+ and npm
- MySQL 8+

## 2. Steps

```bash
unzip CampusDesk_Final_Complete_Project.zip
cd CampusDesk_Final_Complete_Project   # or project root name

cp .env.example .env
```

Edit `.env`:

```
APP_NAME=CampusDesk
APP_LOCALE=km
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campusdesk
DB_USERNAME=root
DB_PASSWORD=secret
```

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

## 3. Demo login

| Email | Role | Password |
|-------|------|----------|
| superadmin@campusdesk.local | Super Admin | password |
| admin@campusdesk.local | Admin | password |
| staff@campusdesk.local | Staff | password |
| student@campusdesk.local | Student | password |

## 4. Storage

Ticket images are stored under `storage/app/ticket-attachments/` (private). Access is only through the authorized `attachments.show` route.
