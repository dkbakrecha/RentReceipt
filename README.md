# RentReceipt

RentReceipt is a Laravel 12 multi-tenant rent receipt MVP for individual landlords.

## Setup

1. Copy `.env.example` to `.env`.
2. Configure MySQL in `.env` (SQLite is configured locally for development).
3. Run `composer install`.
4. Run `php artisan key:generate`.
5. Run `php artisan migrate --seed`.
6. Run `php artisan serve`.

The seeded super-admin account is `admin@example.com` / `password`. Change this password immediately outside development.

## Core modules

- Dashboard
- Landlord profile
- Properties
- Tenants
- Tenancy agreements
- Rent receipts and private PDF downloads
- Receipt cancellation
- Super-admin user-role management

All landlord resources are scoped by `user_id`; policies prevent cross-account access. Receipt creation snapshots landlord, tenant, and property information and stores PDFs privately.

## Tests

Run `php artisan test`.
