# CraveBooks — Book Promotion Platform

A full-stack book promotion and reader discovery web application built with **Laravel 13**, **Vue 3 (Composition API)**, **Tailwind CSS v4**, and **MySQL**.

---

## Features Implemented

### Public Website (4 Pages)
1. **Home (`/`)** — Platform introduction, featured books shelf, transparent preview of the 4 promotion plans, and a newsletter subscription form stored in MySQL.
2. **Books (`/books`)** — Complete catalog of all published books (cover, title, author, price) with live search by title or author.
3. **Book Detail (`/books/:id`)** — Book cover, title, author, price, full synopsis, and inquiry call-to-action.
4. **Contact Us (`/contact`)** — Validated contact form (name, email, message) persisted to `contact_inquiries`.

### Author Dashboard (Role: `author`)
- **Register & Log In** (`/register`, `/login`) via Laravel Sanctum token authentication.
- **Book Management (`/author/books`)** — Create, edit, and delete your own books (`title`, `description`, `cover_image` file upload, `price`), protected by `BookPolicy`.
- **Promotions (`/author/promotions`)** — View the 4 fixed promotion plans, select a plan, choose one of your books, and pick a promotion date.
- **Checkout (`/author/checkout`)** — Order summary with **Demo Card Checkout** (instant confirmation) and **Stripe Test-Mode Checkout** (`stripe/stripe-php` Checkout Session + return verification).
- **My Promotions (`/author/my-promotions`)** — Track all booked promotion campaigns (book, plan, scheduled date, amount, status).

### Admin Dashboard (Role: `admin`)
- **Authors (`/admin/authors`)** — Overview metrics and list of all registered authors (`name`, `email`, `number of books`, `promo orders`).
- **Orders (`/admin/orders`)** — List of all promotion orders (`author`, `book`, `plan`, `date`, `amount`, `status`).
- **Contact Inquiries (`/admin/inquiries`)** — View visitor messages and send an email reply (`ContactInquiryReplyMail`); automatically emails the user and marks the inquiry as **Replied**.
- **Newsletter Subscribers (`/admin/subscribers`)** — List of all homepage newsletter subscribers (`email`, `date subscribed`).

---

## Tech Stack & Architecture

- **Backend:** Laravel 13, PHP 8.3+, Laravel Sanctum, MySQL, Stripe PHP SDK, Pest 4
- **Frontend:** Vue 3 (`<script setup>`), Vue Router 4 (with role-based navigation guards), Tailwind CSS v4, Axios, Lucide Icons
- **Code Design (SOLID):**
  - Form Requests for strict request validation & authorization (`app/Http/Requests/`)
  - API Resources for consistent JSON responses (`app/Http/Resources/`)
  - Domain Services (`BookService`, `BookCoverStorageService`, `PromotionCheckoutService`, `ContactInquiryService`, `NewsletterService`)
  - Strategy / DIP payment abstraction (`PaymentGatewayInterface` with `DemoPaymentGateway` and `StripePaymentGateway` resolved via `PaymentGatewayResolver`)
  - Role middleware (`EnsureUserHasRole`) & `BookPolicy` for strict role and ownership isolation

---

## Prerequisites

- **PHP 8.3+** (Laravel 13 requires PHP 8.3 or newer; e.g., PHP 8.5 via Herd/php.new) with extensions `pdo_mysql`, `mbstring`, `openssl`, `gd`, `fileinfo`
- **Composer 2.x**
- **Node.js 20+** and **npm**
- **MySQL 8.0+ / MariaDB 10.4+** (e.g., XAMPP MySQL)

---

## Local Setup Steps

1. **Clone the repository**
   ```bash
   git clone <your-public-repo-url>
   cd CraveBookTask
   ```

2. **Install backend & frontend dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update `.env` with your MySQL credentials (create an empty MySQL database named `cravebook` first):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cravebook
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create storage symlink, migrate, and seed the database**
   ```bash
   php artisan storage:link
   php artisan migrate --seed
   ```
   This seeds:
   - 1 Admin user
   - 2 sample Authors
   - 4 fixed Promotion Plans (`Newsletter Spotlight`, `Homepage Banner Boost`, `Social & Reader Blast`, `Bestseller Launch Campaign`)
   - 6 sample Books with local cover artwork, plus sample orders, inquiries, and newsletter subscribers.

5. **Build frontend assets and start the server**
   ```bash
   npm run build
   php artisan serve
   ```
   Visit **http://127.0.0.1:8000** in your browser.
   *(For hot-reload development, run `npm run dev` alongside `php artisan serve`.)*

---

## Seeded Login Credentials

| Role   | Email                   | Password       |
| ------ | ----------------------- | -------------- |
| Admin  | `admin@cravebooks.com`  | `Password123!` |
| Author | `elena@cravebooks.com`  | `Password123!` |
| Author | `marcus@cravebooks.com` | `Password123!` |

*(A quick-fill demo credential box is also included on `/login` for convenience.)*

---

## Mail & Stripe Configuration (Optional)

### Email Replies (Admin Contact Inquiries)
By default, `.env` sets `MAIL_MAILER=log` so reply emails are rendered and recorded in `storage/logs/laravel.log` without requiring external SMTP credentials. To send real emails (e.g. via Mailtrap or Gmail SMTP), update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="support@cravebooks.com"
MAIL_FROM_NAME="CraveBooks"
```

### Stripe Test-Mode Checkout
The Checkout page supports **Demo Card Checkout** out of the box. To enable live **Stripe Test Mode** sessions, add your Stripe test keys to `.env`:
```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

---

## Running Tests (Pest)

```bash
php artisan test
```
Tests run against an isolated in-memory SQLite database (`phpunit.xml`) and fake mail/storage drivers, covering public pages, validation, Sanctum auth & role isolation, book CRUD + cover uploads, demo & Stripe test-mode promotion checkout, and admin inquiry email replies.

---

## Assumptions Made

- **Single-page architecture:** Laravel serves the REST API under `/api/*` and mounts the Vue 3 SPA via `resources/views/app.blade.php` for all web routes.
- **API Authentication:** Uses Laravel Sanctum Bearer tokens persisted in `localStorage` for straightforward SPA + API testing.
- **Promotion Plans:** Fixed at 4 seeded plans (`Newsletter Spotlight`, `Homepage Banner Boost`, `Social & Reader Blast`, `Bestseller Launch Campaign`) managed via `PromotionPlanSeeder`.
- **Payment Modes:** Provides both instant dummy confirmation (`Demo Card Checkout`) and optional `Stripe Test Mode` Checkout Sessions so the platform works cleanly with or without Stripe API keys.
- **Sample Cover Images:** Seeded books generate crisp local SVG cover files in `storage/app/public/covers/` so all book cards render reliably offline.
