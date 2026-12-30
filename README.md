# Calpo — Inventory & Sales Management System

A full-stack Laravel business management application developed by **Chadrack Irabaruta**. Calpo brings stock management, purchasing, sales, invoicing and business reporting into one web application.

## Features

- Product catalog, categories and stock tracking
- Customer and supplier management
- Purchase and sale transactions with line items and statuses
- PDF invoices and business reports
- Sales, stock, profitability and date-based dashboard analytics
- Session-based authentication, administrator access and feature-level permissions
- Activity logging

## Technology stack

PHP 8.2+ · Laravel 11 · MySQL · Blade · Livewire/Volt · Laravel Breeze · JavaScript · Bootstrap · Tailwind CSS · Vite · Dompdf/mPDF

## Architecture

```mermaid
flowchart LR
    A[Browser] --> B[Blade / Livewire]
    B --> C[Laravel routes and middleware]
    C --> D[Controllers]
    D --> E[Eloquent models]
    E --> F[(MySQL)]
    D --> G[PDF invoices and reports]
```

## Getting started

Requirements: PHP 8.2+, Composer, Node.js/npm and MySQL.

```bash
git clone https://github.com/chadrackirabaruta/calpo-inventory-sales.git
cd calpo-inventory-sales
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a new, empty MySQL database named `calpo`, import `database/schema.sql`, and configure the database connection in your local `.env`. The schema is structure-only; no original customer, transaction or account records are included. Historical migrations do not cover the complete final database, so do not run them over the imported schema.

```bash
php artisan calpo:create-admin
npm run build
php artisan serve
```

Visit http://127.0.0.1:8000 and sign in using the administrator credentials you created. If your Livewire assets are missing, run `php artisan livewire:publish --assets`.

## Development status

This is a portfolio source release. The original code and tests are included, but the sanitized release has not been run end-to-end. Use synthetic data for demonstrations. Review authorization, database migrations, dependencies and deployment configuration before production use.

## Credits

Application development: Chadrack Irabaruta.

The frontend uses the NiceAdmin template by BootstrapMade and third-party frameworks, fonts and libraries. Their original notices and license terms remain applicable.
