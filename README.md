# A4 Express Laravel API

**Everyday finds, a universe of choices.**

Laravel 12 marketplace backend with Sanctum authentication and an API-backed product catalog. The React frontend lives in a separate sibling project, `e-commerce-fe`.

## Setup

Requires PHP 8.2+, Composer, and MySQL 8+ (SQLite is supported for local development). Copy `.env.example` to `.env`, generate a key, and configure your local database. Never commit `.env` or credentials.

```text
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=DemoCatalogSeeder
php artisan serve --host=127.0.0.1 --port=8000
```

The optional demo seeder creates categories, a shop, variants/inventory, and twelve products. The bundled product images are served by the React frontend from `public/products`. It is idempotent. Provision your own administrator interactively with `php artisan app:create-admin your-email@example.com`; the command prompts for the password without printing it. Do not use the demo seller account as an admin.

## API and permissions

Public: `POST /api/register`, `POST /api/login`, and `GET /api/test`. Registration always assigns the `buyer` role, regardless of extra fields sent by a client.

All product routes require a Sanctum bearer token. Any authenticated account can `GET /api/products` and `GET /api/products/{id}`. Only an admin can `POST /api/products`, `PUT/PATCH /api/products/{id}`, or `DELETE /api/products/{id}`. Requests without a token return 401; authenticated non-admin writes return 403. `POST /api/logout` revokes the current token. `GET /api/me` returns the current safe user profile.

Create payload: `shop_id`, `category_id`, `name`, `slug`, `price`, and `stock` are required; `description` and `image` are optional. Responses use Laravel API Resources and wrap records in `data`. Other marketplace routes and their resource controllers are defined in `routes/api.php`.

## Limits

This class project still has other marketplace resource endpoints that need object-level ownership policies and transactional workflows before public deployment. Do not publish a running API without securing those endpoints. MySQL integration and production deployment settings must be verified in the target environment.

## Group and repository

Group: _add your group name and member GitHub usernames here_. Backend repository: _add your public GitHub URL here_. Git workflow and submission checklist: `docs/ACTIVITY_8_CHECKLIST.md`.
