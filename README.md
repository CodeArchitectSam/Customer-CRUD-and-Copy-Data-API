# Customer CRUD and Copy Data API

A password-protected customer relationship management (CRM) web application built with Laravel 13. Provides authenticated users with the ability to view, search, add, edit, and duplicate customer records.

## Requirements

- PHP ^8.3
- Composer
- Node.js & npm
- MySQL (or SQLite for local development)

## Setup

1. **Clone the repository** and enter the project directory.

2. **Install PHP dependencies:**

   ```bash
   composer install
   ```

3. **Create environment file** and generate an application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure your database** in `.env`. Defaults (MySQL):

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=topalign
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   For SQLite, change to:
   ```
   DB_CONNECTION=sqlite
   ```
   and create the database file:
   ```bash
   touch database/database.sqlite
   ```

5. **Run database migrations:**

   ```bash
   php artisan migrate
   php artisan db:seed
   ```
6. **Install and build frontend assets:**

   ```bash
   npm install
   npm run build
   ```

## Running the Application

Start the dev server, queue listener, and Vite hot-reloading all at once:

```bash
composer dev
```

This runs three processes concurrently:
- `php artisan serve` – development server at `http://localhost:8000`
- `php artisan queue:listen --tries=1` – queue worker
- `npm run dev` – Vite dev server for hot-reloading


## Project Overview

| Feature | Description |
|---|---|
| **Authentication** | Custom session-based login with password reset (email-based) |
| **Customer Management** | View, search (server-side DataTables), create, edit, and update customer records |
| **Data Copy** | Copy records from `customers` to `customer2` table  |
| **Dashboard** | Post-login landing page with navigation |

## Tech Stack

- **Backend:** Laravel 13.x (PHP 8.3+)
- **Frontend:** Blade, Tailwind CSS v4, jQuery 3.7, DataTables 2.2.2
- **Build tool:** Vite with Laravel plugin
- **Database:** MySQL (configurable)
