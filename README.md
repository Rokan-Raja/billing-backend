# Billing Backend

A Laravel 12 billing API and Inertia/Vue web application for authentication, products, orders, and sales reports. It is designed to work with the `billing-app` React Native client.

## Features

- Sanctum-based login and logout
- Authenticated user profile
- Product CRUD operations
- Order creation, listing, details, and deletion
- Daily and monthly reports
- Store information on the authenticated user
- Laravel web application shell
- Inertia with Vue 3 support

## Technology stack

- Laravel 12
- PHP 8.2+
- Laravel Sanctum
- Inertia.js
- Vue 3
- TypeScript
- Vite
- Tailwind CSS
- SQLite by default, with MySQL or another Laravel-supported database also supported

## API endpoints

All protected endpoints require a Sanctum bearer token.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| POST | `/api/login` | Authenticate a user |
| POST | `/api/logout` | Revoke the current session |
| GET | `/api/user` | Get the authenticated user and store |
| PUT | `/api/user` | Update the authenticated profile |
| GET/POST/PUT/DELETE | `/api/products` | Product CRUD operations |
| GET/POST | `/api/orders` | List or create orders |
| GET/DELETE | `/api/orders/{order}` | Read or delete an order |
| GET | `/api/reports/daily` | Get the daily report |
| GET | `/api/reports/monthly` | Get the monthly report |

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- A database supported by Laravel
- SQLite PHP extension if using SQLite

## Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/Rokan-Raja/billing-backend.git
   cd billing-backend
   ```

2. Install dependencies and create the environment file:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   npm install
   ```

3. Create the database. For SQLite:

   ```bash
   touch database/database.sqlite
   ```

   Set `DB_CONNECTION=sqlite` in `.env` and leave `DB_DATABASE` blank or use an absolute SQLite path.

4. Run migrations:

   ```bash
   php artisan migrate
   ```

5. Start the backend and frontend development servers:

   ```bash
   composer run dev
   ```

   Alternatively:

   ```bash
   php artisan serve
   npm run dev
   ```

## Testing

```bash
php artisan test
```

## Related repository

- [Billing app](https://github.com/Rokan-Raja/billing-app)

## Author

Built by [Rokan Raja](https://github.com/Rokan-Raja).
