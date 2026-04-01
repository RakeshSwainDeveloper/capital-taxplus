# CapitalTax Plus

> A full-stack tax consultancy web platform built with **Laravel 12** — providing ITR & GST filing services, OTP-based authentication, document uploads, slot booking, and more.

---

## Table of Contents

- [Tech Stack](#tech-stack)
- [Architecture Overview](#architecture-overview)
- [Features](#features)
- [Directory Structure](#directory-structure)
- [Database Models](#database-models)
- [Routing](#routing)
- [Authentication](#authentication)
- [Getting Started](#getting-started)
- [Docker Deployment](#docker-deployment)
- [Scripts](#scripts)

---

## Tech Stack

| Layer         | Technology                              |
| ------------- | --------------------------------------- |
| **Backend**   | PHP 8.2, Laravel 12                     |
| **Auth**      | Laravel Sanctum (token + session-based) |
| **Frontend**  | Blade templates, Tailwind CSS 4         |
| **Bundler**   | Vite 7 via `laravel-vite-plugin`        |
| **Database**  | PostgreSQL (production) / SQLite (dev)  |
| **Queue**     | Database driver                         |
| **Mail**      | Laravel Mail (log driver in dev)        |
| **HTTP**      | Axios                                   |
| **Container** | Docker (PHP 8.2-cli image)              |

---

## Architecture Overview

The application follows a **multi-role architecture** with three isolated route groups:

```
┌─────────────────────────────────────────────┐
│                  web.php                    │
│                                             │
│  ┌───────────┐  ┌──────────┐  ┌──────────┐  │
│  │   User    │  │  Agency  │  │  Admin   │  │
│  │  (root)   │  │ /agency  │  │  /admin  │  │
│  └───────────┘  └──────────┘  └──────────┘  │
│                                             │
│  user.php       agency.php     admin.php    │
└─────────────────────────────────────────────┘
```

- **User** — Public-facing pages (home, services, ITR/GST filing, contact, pricing, blog, FAQ) and authenticated user features.
- **Agency** — Agency dashboard at `/agency` for partner agencies.
- **Admin** — Admin dashboard at `/admin` for internal management.

---

## Features

### Public Pages

- **Home** — Landing page with service highlights
- **About** — Company information
- **Services** — Overview of all offered services
- **Pricing** — Service pricing plans
- **Contact** — Contact form
- **Blog** — Articles and tax-related content
- **FAQ** — Frequently asked questions
- **Coming Soon** — Placeholder for upcoming features

### Authentication (OTP-Based)

- Mobile number login with 6-digit OTP verification
- Auto-registration for new users on first OTP request
- Session-based OTP storage with 5-minute expiry
- Traditional email/password registration (with strong password validation)
- Sanctum-protected routes for authenticated features

### ITR Filing

- Multi-step ITR application form (AJAX-driven)
- Document upload with file management
- View uploaded documents per application
- Offline payment request flow
- Admin email notifications for payments (`AdminPaymentNotification` Mailable)
- User email verification and update

### GST Filing

- GST filing form and submission flow (authenticated)

### Slot Booking

- Book consultation slots with the tax team

### AI Chat Widget

- Chat widget with automated reply system

### Admin & Agency Dashboards

- Separate dashboards for admin and agency roles
- Prefixed routes for isolated access

---

## Directory Structure

```
taxplus/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   └── AdminController.php
│   │   │   ├── Agency/
│   │   │   │   └── AgencyController.php
│   │   │   ├── Api/
│   │   │   │   └── AuthController.php       # OTP login, register, logout
│   │   │   └── User/
│   │   │       ├── AboutController.php
│   │   │       ├── ChatWidgetController.php
│   │   │       ├── ComingSoonController.php
│   │   │       ├── ContactController.php
│   │   │       ├── LoginController.php
│   │   │       ├── PricingController.php
│   │   │       ├── ServiceController.php    # ITR & GST filing logic
│   │   │       ├── SlotBookingController.php
│   │   │       └── UserController.php
│   │   └── Kernel.php
│   ├── Mail/
│   │   └── AdminPaymentNotification.php
│   ├── Models/
│   │   ├── CustomSupport.php                # Service plans
│   │   ├── Otp.php                          # OTP records
│   │   ├── User.php
│   │   ├── UserItrDocument.php              # ITR document uploads
│   │   └── UserRegistrationForm.php         # ITR application forms
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── create_users_table
│   │   ├── create_cache_table
│   │   ├── create_jobs_table
│   │   ├── create_personal_access_tokens_table
│   │   ├── create_otps_table
│   │   ├── create_custom_support_table
│   │   └── create_user_registration_form_table
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── css/                                 # 14 stylesheets
│   ├── js/                                  # 4 JS files
│   ├── images/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php                # Main layout
│       │   ├── header.blade.php
│       │   ├── footer.blade.php
│       │   └── sidebar.blade.php
│       ├── user/                            # 12 user-facing views
│       ├── admin/
│       ├── agency/
│       └── emails/
├── routes/
│   ├── web.php                              # Entry point, includes all route files
│   ├── user.php                             # User routes
│   ├── admin.php                            # Admin routes (/admin)
│   ├── agency.php                           # Agency routes (/agency)
│   └── console.php
├── public/
├── config/
├── Dockerfile
├── composer.json
├── package.json
└── vite.config.js
```

---

## Database Models

| Model                  | Table                    | Purpose                                     |
| ---------------------- | ------------------------ | ------------------------------------------- |
| `User`                 | `users`                  | User accounts (email field stores mobile #) |
| `Otp`                  | `otps`                   | OTP records for authentication              |
| `CustomSupport`        | `custom_support`         | Service/support plans and pricing           |
| `UserRegistrationForm` | `user_registration_form` | ITR application submissions                 |
| `UserItrDocument`      | `user_itr_documents`     | Uploaded ITR documents per application      |

### Key Relationships

- `UserRegistrationForm` → `CustomSupport` (via `source_id`, belongs-to as `plan`)

---

## Routing

### Public Routes (no auth)

| Method | URI                    | Name                | Description       |
| ------ | ---------------------- | ------------------- | ----------------- |
| GET    | `/`                    | `user.home`         | Home page         |
| GET    | `/contact`             | `user.contact`      | Contact page      |
| GET    | `/pricing`             | `user.pricing`      | Pricing page      |
| GET    | `/about`               | `user.about`        | About page        |
| GET    | `/service`             | `user.service`      | Service page      |
| GET    | `/faq`                 | `user.faq`          | FAQ page          |
| GET    | `/blog`                | `user.blog`         | Blog page         |
| GET    | `/coming-soon/{page?}` | `comingsoon.show`   | Coming soon page  |
| POST   | `/slot-book`           | `slot.book`         | Book a slot       |
| POST   | `/chat-widget/reply`   | `chat.widget.reply` | Chat widget reply |

### Auth Routes

| Method | URI           | Name                   | Description         |
| ------ | ------------- | ---------------------- | ------------------- |
| GET    | `/login`      | `login`                | Show login form     |
| POST   | `/login`      | —                      | Send OTP            |
| POST   | `/verify-otp` | `verify.otp`           | Verify OTP          |
| GET    | `/register`   | `api.register-loading` | Show register form  |
| POST   | `/register`   | `api.register`         | Submit registration |

### Authenticated User Routes (Sanctum)

| Method | URI                  | Name                     |
| ------ | -------------------- | ------------------------ |
| POST   | `/logout`            | —                        |
| GET    | `/itr-filing`        | `user.itr-filing`        |
| POST   | `/itr-filing/submit` | `user.itr-filing.submit` |
| GET    | `/gst-filing`        | `user.gst-filing`        |

---

## Authentication

The app uses a **two-step OTP login** flow:

1. User enters their **10-digit mobile number**.
2. The system generates a **6-digit OTP**, stores it in the session (5-min expiry), and displays it via alert (SMS integration pending).
3. User submits the OTP for verification.
4. On success, the user is logged in via `Auth::login()` and the session is regenerated.
5. If the mobile number doesn't exist, the user is **auto-registered**.

> **Note:** The `email` column in the `users` table is repurposed to store the mobile number.

---

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- PostgreSQL (production) or SQLite (development)

### Installation

```bash
# Clone the repository
git clone <repository-url>
cd taxplus

# Run the full setup script (install deps, generate key, migrate, build assets)
composer setup
```

### Development Server

```bash
# Starts Laravel server, queue listener, Pail log viewer, and Vite dev server concurrently
composer dev
```

This uses `concurrently` to run four processes:

- `php artisan serve` — Laravel dev server
- `php artisan queue:listen --tries=1` — Queue worker
- `php artisan pail --timeout=0` — Real-time log viewer
- `npm run dev` — Vite HMR dev server

### Run Tests

```bash
composer test
```

---

## Docker Deployment

The project includes a `Dockerfile` for containerized deployment:

```bash
# Build the image
docker build -t taxplus .

# Run the container
docker run -p 10000:10000 taxplus
```

- Uses `php:8.2-cli` base image
- Installs PHP, Node.js, Composer
- Builds production assets via `npm run build`
- Exposes port **10000**
- Runs `php artisan serve --host=0.0.0.0 --port=10000`

---

## Scripts

| Script           | Command      | Description                                       |
| ---------------- | ------------ | ------------------------------------------------- |
| `composer setup` | —            | Full project setup (install, key, migrate, build) |
| `composer dev`   | —            | Start all dev servers concurrently                |
| `composer test`  | —            | Clear config and run PHPUnit tests                |
| `npm run dev`    | `vite`       | Start Vite dev server with HMR                    |
| `npm run build`  | `vite build` | Build production assets                           |
