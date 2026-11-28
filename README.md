# Simple POS (Laravel) — IT0049 Midterm Project

A complete Point-of-Sale system built with Laravel: product, customer and staff management with
validated forms and image upload, staff login, and a sales workflow that decreases stock and refuses
to oversell.

## Features

| Area | What it does |
|------|--------------|
| Authentication | Username + password login. Every management page sits behind the `auth` middleware; guests are redirected to `/login`. |
| Products | List, add, edit, archive (soft delete) and restore. Image upload is validated (JPG/PNG, max 2 MB), center-cropped to a 600×600 square, and only the filename is stored. |
| Customers | Full CRUD. Deleting a customer keeps their past sales (the customer is set to NULL). |
| Staff (users) | Full CRUD, hashed passwords, avatar upload (JPG/PNG, max 2 MB, prepared as a 200×200 thumbnail). You cannot delete yourself or a staff member who has recorded sales. |
| Record Sale | Pick a product, optionally a customer, enter a quantity. Stock decreases by that quantity; a quantity above the available stock is rejected with a clear message. Runs in a database transaction with a row lock. |
| Sales History | Paginated list: product, customer, staff member, quantity, total and date. |

## Structure

```
routes/web.php                      public routes + auth-protected group
app/Http/Controllers/               Auth, Page, Product, Customer, User, Sale
app/Http/Requests/                  validation: Product, Customer, User, Sale
app/Services/SalesService.php       records a sale + updates stock atomically
app/Services/ImageService.php       validates-by-content, crops, resizes, stores uploads (GD)
app/Models/                         Product, Customer, User, Sale
database/migrations/                products, customers, users, sales (+ sessions/cache/jobs)
database/seeders/                   users, customers, products, sales
resources/views/                    Blade templates (shared form partials)
tests/Feature/                      Pest tests for auth, CRUD, uploads, sales
```

Schema relationships: `sales.product_id → products`, `sales.customer_id → customers` (nullable),
`sales.sold_by → users`.

## Requirements

- PHP 8.3+ with the `gd`, `fileinfo`, `mbstring` and `pdo_sqlite` (or `pdo_mysql`) extensions
- Composer

## Setup and run locally

```bash
git clone <your-repo-url> pos-laravel
cd pos-laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan storage:link              # makes uploaded images reachable at /storage
php artisan serve
```

Open http://127.0.0.1:8000 and log in with a seeded account:

| Username | Password |
|----------|----------|
| `tsmith` | `password` |
| `tsmith` | `imppassword123` |

(`rfernandez`, `mtorres`, `inavarro` and `dramos` also use `password`. Change these before any real use.)

### Using MySQL instead

Create an empty database, then in `.env` set `DB_CONNECTION=mysql` and the `DB_HOST`, `DB_DATABASE`,
`DB_USERNAME` and `DB_PASSWORD` values, and run `php artisan migrate --seed`.

## Run the tests

```bash
php artisan test --compact
```

## Deployment notes

- Point the web root at `public/`.
- Set `APP_ENV=production`, `APP_DEBUG=false`, a real `APP_URL`, and the database credentials.
- Run `php artisan migrate --force --seed`, `php artisan storage:link`, and make `storage/` and
  `bootstrap/cache/` writable.
- Seed only once; the seeded accounts use a known password.
