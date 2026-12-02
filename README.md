# Ilham Ramadhan — Resume & Portfolio

A database-driven personal resume, CV, and portfolio website built with Laravel 12, MySQL, Blade, Tailwind CSS 4, and Vite. The current public content and media are bundled as a reproducible seed and can be maintained through the protected admin panel.

## Features

- Public Home, About, Experience, Portfolio, Project Detail, Skills, Certificates, and Contact pages
- Dark-first responsive UI, subtle scroll reveals, semantic markup, canonical/OG metadata, and Person JSON-LD
- MySQL-backed profile, experience, education, skill, certificate, project, gallery, social-link, and setting data
- Admin authentication and admin-only middleware
- Account security page for changing the admin password and signing out other sessions
- CRUD workflows with Form Request validation
- Interactive crop workflow for every admin image upload, using the same 4:5 or 16:10 ratio as the public website
- Drag-and-drop display ordering for admin content tables, portfolio cards, and project gallery screenshots
- Reproducible database and public-media snapshot for fresh installations
- Replaceable downloadable Resume PDF
- Contact Mailable using the configured Laravel mail driver
- Feature tests for public pages, contact, download, authentication, authorization, and CRUD

## Requirements

- PHP 8.3 or newer with `curl`, `fileinfo`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, and `zip`
- Composer 2
- MySQL 8+ or MariaDB 10.4+
- Node.js 20+ and npm

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create the database configured in `.env`, then run:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. The admin login is at `/admin/login`.

Seeded development credentials are read from:

```dotenv
ADMIN_EMAIL=your-admin@example.com
ADMIN_PASSWORD=ChangeMe123!
```

Set a strong, unique password before a public deployment. Running the seeder again updates the seeded admin password from these environment values.

`DatabaseSeeder` restores the content snapshot from `database/seeders/data/portfolio-content.json` and copies its bundled media from `database/seeders/assets/public` to `storage/app/public`. It can be run again without duplicating records; project gallery rows are rebuilt in their saved order.

## Content management

The admin navigation provides dedicated sections for:

- Profile and portrait
- Experience
- Education
- Skills grouped as Languages, Frameworks, Databases, and Tools
- Certificates and credential images
- Portfolio projects, thumbnails, technology stacks, and galleries
- Social links
- Public Resume PDF
- Account security and admin password

Uploaded files use Laravel's `public` disk. The web server therefore needs the `public/storage` symlink created by `php artisan storage:link`.

## Testing and quality checks

```bash
php artisan test
./vendor/bin/pint --test
npm run build
```

## VPS deployment

1. Point the web server document root to the project's `public` directory.
2. Configure production values in `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, MySQL credentials, mail transport, and a strong admin password.
3. Install and prepare the release:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

4. Give the web-server user write access to `storage` and `bootstrap/cache`.
5. Configure TLS, backups for MySQL and `storage/app/public`, and a cron entry for Laravel's scheduler if future scheduled tasks are added.

An Nginx starting point is available at `deploy/nginx.conf.example`. Replace the domain, PHP-FPM socket, and release path to match the server.
