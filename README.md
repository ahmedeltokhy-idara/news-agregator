# News Aggregator (Laravel)

A simple news aggregation API built with Laravel. It fetches articles from multiple sources and exposes endpoints for listing articles and categories.

This document describes how to install, configure, and run the project locally.

## Requirements

- PHP >= 8.2
- Composer >= 2.5
- MySQL or PostgreSQL (or any database supported by Laravel)
- Node.js (optional, only if you plan to work on frontend assets)

## 1) Clone the repository

```
git clone <your-repo-url> news-agregator
cd news-agregator
```

## 2) Install PHP dependencies

```
composer install
```

If you are using Laravel Sail or Docker, you can adapt the steps accordingly. These instructions assume you are running PHP locally.

## 3) Configure environment

- Copy `.env.example` to `.env`:

```
cp .env.example .env
```

- Generate the application key:

```
php artisan key:generate
```

- Edit `.env` and set your database connection details, for example:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=news_agregator
DB_USERNAME=root
DB_PASSWORD=secret
```

- Optionally set `APP_URL=http://localhost:8000` (or your desired host/port).
- Set provider API keys (used by the seeder and fetching services):

```
# in .env
NEWSAPI_KEY=your_newsapi_key
NYT_KEY=your_nyt_key
GUARDIAN_KEY=your_guardian_key
```

## 4) Create database and run migrations

Ensure the database defined in `.env` exists. Then run:

```
php artisan migrate --seed
```

Seeding will populate the `sources` table with the supported providers (NewsAPI, NYTimes, Guardian). API keys are NOT stored in code anymore — the seeder reads them from your `.env` file (NEWSAPI_KEY, NYT_KEY, GUARDIAN_KEY). Update `.env` and re-seed if you change them.

## 5) Run the application

Start the local development server:

```
php artisan serve
```

The API will be available at `http://127.0.0.1:8000` (default).

## 6) Schedule the news fetching job

This project defines a scheduled command `news:fetch` (see `routes/console.php`). To keep articles up to date, you must run Laravel's scheduler.

You have two options:

- Development (foreground worker):
```
php artisan schedule:work
```

- Production (cron): add this cron entry for the web server user:
```
* * * * * cd /path/to/news-agregator && php artisan schedule:run >> /dev/null 2>&1
```

## 7) API endpoints (quick reference)

- GET /api/articles — list articles with optional filters
- GET /api/articles/{id} — show a single article
- GET /api/categories — list available categories

Example:
```
curl http://127.0.0.1:8000/api/articles
```

## 8) Running tests

```
php artisan test
```

or

```
./vendor/bin/phpunit
```

## 9) Push to GitHub

- Create an empty repository on GitHub (do not add a README, .gitignore, or license; we'll push everything from here).
- Initialize git and commit:
```
git init
# If you previously committed vendor/ or node_modules/, untrack them now
# (safe to run even if they weren't committed)
git rm -r --cached vendor node_modules 2>/dev/null || true

git add .
git commit -m "Initial commit: News Aggregator"
```
- Set the remote and push:
```
git branch -M main
git remote add origin <your-github-repo-url>
git push -u origin main
```
- Important: never commit your .env file or API keys. If keys were ever committed, rotate/regenerate them immediately.

## Troubleshooting

- If migrations fail, check your database credentials in `.env` and ensure the database exists.
- If article fetching doesn’t run, make sure the scheduler is running (`schedule:work`) or your cron is configured.
- If you change seeder values for API keys, re-run seeding:
```
php artisan db:seed --class=DatabaseSeeder
```

## License

This project is open-sourced software licensed under the MIT license.
