# Sudagold Gold Sales and Management System

Production-oriented Laravel 12 MVC application for gold inventory, sales, payments, customer operations, and reporting.

## Features
- Laravel Breeze-ready authentication with role-based authorization policies (Admin, Manager, Sales Employee, Accountant).
- Product management with stock in grams, purity, and price per gram.
- Customer management with order history linkage.
- Sales order creation with itemized lines and automatic amount computation.
- Inventory auto-deduction and auditable inventory logs.
- Partial/full payment tracking for cash and bank transfer.
- Dashboard metrics and low-stock alerts.
- Reporting module with daily sales PDF export.

## Data Flow Diagram (Logical)
1. **User Input**: Authenticated users submit forms for products, customers, orders, and payments.
2. **Processing**: Request validation -> Controller -> Service layer business logic -> Policy authorization checks.
3. **Storage**: Eloquent ORM persists into MySQL tables (`products`, `orders`, `order_items`, `payments`, `inventory_logs`, etc.).
4. **Output/Reports**: Dashboard widgets + Blade report views + PDF export from report controller.

## Core Workflows
- **Login**: Breeze auth routes -> middleware `auth` -> protected modules.
- **Product Creation**: request validation -> Product model create -> inventory baseline available.
- **Order Creation**: validate items -> transactional order save -> inventory deduction per product.
- **Inventory Update**: stock change + inventory log entry for traceability.
- **Payment Recording**: payment validated, balance checked, status computed (partial/paid).

## Deployment (Apache/Nginx)
```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Security
- Route protection via `auth` middleware.
- Authorization policies for all key modules.
- Server-side form request validation.
- Eloquent ORM (no raw SQL required).
- CSRF tokens in all POST forms.

