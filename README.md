# ACN STORE

A PHP 8.1+ / MySQL gaming top-up storefront starter for ACN STORE.

## Included in the development branch

- Customer storefront with active product catalog and NPR pricing
- Customer order request form and order-reference tracking
- Admin authentication with password hashing, session regeneration, and CSRF protection
- Admin dashboard, product/price editor, and order status manager
- Homepage banner manager with direct JPG/PNG/WebP uploads (5 MB limit) and HTTPS image URLs
- Editable store tagline, WhatsApp contact, support email, payment instructions, and homepage announcement
- eSewa ePay v2 and Khalti KPG-2 checkout adapters with server-side payment verification (merchant credentials required)
- Payment ledger and verified-payment fulfillment queue
- Restricted developer dashboard with disabled test-mode supplier registration
- PDO database layer, audit-log table, and MySQL schema/migration

## Quick start

1. Read [docs/SETUP.md](docs/SETUP.md).
2. Copy `.env.example` to `.env` and set your local database details.
3. For a fresh installation, import [database/install.sql](database/install.sql). For an existing database, back it up and run [database/upgrade_content_manager.sql](database/upgrade_content_manager.sql) and [database/upgrade_payments.sql](database/upgrade_payments.sql) once each.
4. Create the first admin using the password-hash instructions in the setup guide.
5. Open `/index.php`; sign in at `/admin/login.php`.

## Important

This is a development foundation, not a deployed or production-tested automatic top-up platform. Payment adapters verify eSewa/Khalti payments and enqueue paid orders, but supplier registration only stores supplier metadata; it does not call supplier APIs. Supplier-specific adapters and an idempotent fulfillment worker still need the selected supplier's official API documentation, credentials, and end-to-end testing. Supplier fulfillment must remain disabled until those steps are complete.

Keep the `.env` file private and never commit API keys, passwords, or customer data.