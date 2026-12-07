# Canobs Global Travel and Tours Limited

A modern one-page website for **Canobs Global Travel and Tours Limited**, a Nigerian travel and tourism company. The site presents the company's about information, vision, mission, core services, commitment, and an enquiry form, with a small admin panel for managing enquiries and site settings.

## Tech Stack

- Laravel 12
- Blade templates
- Tailwind CSS 4
- Vite
- Alpine.js (admin sidebar)
- Vanilla JavaScript (mobile navigation and scroll effects)
- SQLite by default

## Features

### Public Website
- Single-page landing site with anchor navigation
- Hero, trust strip, about, vision and mission, nine core services, commitment, and contact sections
- Responsive mobile menu and scroll-aware navigation
- Travel enquiry form with validation and database storage
- Email notification for new enquiries (logged by default in local development)
- Privacy Policy and Terms & Conditions pages
- SEO meta tags and Open Graph metadata

### Admin Panel
- Secure login
- Dashboard with enquiry totals and recent enquiries
- Enquiry search, status filters, status updates, internal notes, and deletion
- Site settings for contact details and social links

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

The application is available at `http://localhost:8000`.

For a one-command setup, run `composer setup`. For local development with the PHP server and Vite running together, run `composer dev`.

## Admin Access

- URL: `http://localhost:8000/login`
- Email: `admin@canobsglobaltravel.com`
- Password: `ChangeMe123!`

These credentials come from `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env`. Change the password before deploying to production.

## Contact Details

The site intentionally does not display invented contact information. Add the company's real phone number, WhatsApp number, email address, office address, business hours, and social links through the admin **Settings** page when available.

## Enquiry Email

Local development uses `MAIL_MAILER=log`, so enquiry notifications are written to `storage/logs/laravel.log`. Configure a real mailer in `.env` and set the destination address in the admin Settings page to receive email notifications.

## Project Structure

```
app/
  Http/
    Controllers/
      Admin/           Admin dashboard, enquiries, and settings
      Auth/            Login and logout
      HomeController   Public landing, enquiry, privacy, and terms
    Middleware/
    Requests/          Enquiry validation
  Models/              Enquiry, SiteSetting, User
database/
  migrations/          Users, cache, jobs, enquiries, site settings
  seeders/             Admin user and default settings
resources/
  css/                 Tailwind theme and component styles
  js/                  Scroll reveal and navigation helpers
  views/
    admin/             Admin dashboard, enquiries, settings
    auth/              Login screen
    components/        Logo, navbar, footer, service icons
    layouts/           Public and admin layouts
    pages/             Home, privacy, terms
routes/
  web.php              Public, auth, and admin routes
```

## Production Checklist

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Set a real `APP_URL`.
- Change the seeded admin password.
- Configure a real mailer and destination email.
- Run `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache`.
- Serve the `public` directory as the web root.
