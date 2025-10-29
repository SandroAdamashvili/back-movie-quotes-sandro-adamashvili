# back-movie-quotes-sandro-adamashvili

## 📑 Table of Contents

-   [Introduction](#introduction)
-   [Prerequisites](#prerequisites)
-   [Tech Stack](#tech-stack)
-   [Getting Started](#getting-started)
-   [Development](#development)
-   [Resources](#resources)

---

## Introduction

**Movie Quotes** is a full-stack application where users can:

-   Add and manage movies with posters and genres
-   Create, edit, and delete memorable quotes
-   Like and comment on quotes
-   Receive real-time notifications for interactions
-   Authenticate securely via **Sanctum SPA** or **Google OAuth**

The project provides a public-facing API for the front-end, handling authentication, authorization, broadcasting events, media uploads, and database operations.  
It is built with **modern Laravel 12 architecture**, ensuring best practices in API design, testing, and CI/CD deployment.

---

## Prerequisites

Before working with this project, ensure the following tools are installed:

-   PHP **8.3** or higher
-   Composer
-   Node.js **v18** or higher
-   NPM
-   MySQL or SQLite
-   Required PHP extensions for Laravel
-   Git

---

## Tech Stack

-   **Framework:** Laravel 12
-   **API Protection:** Laravel Sanctum (SPA authentication)
-   **OAuth:** Laravel Socialite (Google login)
-   **Database:** MySQL
-   **File Uploads:** Spatie Media Library
-   **Query Builder:** Spatie Laravel Query Builder
-   **Broadcasting:** Laravel Echo + Pusher
-   **Testing:** Pest
-   **Linter & Formatter:** Laravel Pint
-   **CI/CD:** GitHub Actions with deployment pipeline

---

## Getting Started

### Server Setup

Clone the repository and set up the project:

```bash
git clone https://github.com/my-app.git
cd my-app
```

Install dependencies:

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

### Configure Environment

Update your .env file for local development:

```ini
APP_URL=https://app-url.ge
FRONTEND_URL=https://front-app-url.ge
SANCTUM_STATEFUL_DOMAINS=front-app-url.ge

SESSION_DOMAIN=app-domain.ge

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

also, configure mail, google and pusher variables.

```ini
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://your-frontend.com/google-callback

PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
```

### Finalize Setup

Run optimizations and migrations:

```bash
php artisan optimize
php artisan migrate
```

In addition, you should also configure Supervisor (or another process manager) on your server to keep Laravel queue workers running continuously.
Refer to the [Laravel Supervisor Docs](https://laravel.com/docs/12.x/queues#supervisor-configuration).

## Development

### Useful Commands

Start the Laravel development locally:

```bash
php artisan serve
```

Run tests with:

```bash
php artisan test
```

or

```bash
./vendor/bin/pest
```

Apply code formatting with:

```bash
./vendor/bin/pint
```

or

```bash
composer pint
```

### CI/CD Pipeline

This project uses GitHub Actions for continuous deployment.
On every push to the main branch, the pipeline automatically:

1. Connects to the server via SSH
2. Puts the app in maintenance mode (php artisan down)
3. Pulls the latest code (git pull)
4. Installs PHP dependencies (composer install --no-dev)
5. Installs Node.js dependencies (npm ci)
6. Builds frontend assets (npm run build)
7. Runs database migrations (php artisan migrate --force)
8. Optimizes the application (php artisan optimize)
9. Restarts queue workers (php artisan queue:restart)
10. Brings the app back online (php artisan up)

You can find the pipeline definition in .github/workflows/(cd.yml or ci.yml).

### Database Design

<img src="public/assets/drawSQL-movie-quotes.png" alt="movie quotes database design" />

## Resources

-   [Database Design Diagram](https://drawsql.app/teams/sandro-6/diagrams/movie-quotes)

-   [Backend Repository](https://github.com/RedberryInternship/back-movie-quotes-sandro-adamashvili)

-   [Frontend Repository](https://github.com/RedberryInternship/front-movie-quotes-sandro-adamashvili)

-   [Assignement Docs](https://redberry.gitbook.io/assignment-v-movie-quotes-upgraded)

-   [Figma Design](https://www.figma.com/design/5uMXCg3itJwpzh9cVIK3hA/Movie-Quotes-Bootcamp-assignment?node-id=0-1&p=f&t=7kGxVXIMycs9OhsH-0)

-   [Deployed Website (back)](https://api.movie-quotes.sandro-adamashvili.redberryinternship.ge/)

-   [Deployed Website (front)](https://movie-quotes.sandro-adamashvili.redberryinternship.ge/)
