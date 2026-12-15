# ACN STORE

A PHP 8.1+ / MySQL gaming top-up storefront starter for ACN STORE.

## Included in the development branch

- Customer storefront with active product catalog and NPR pricing
- Customer order request form and order-reference tracking
- Admin authentication with password hashing, session regeneration, and CSRF protection
- Admin dashboard, product/price editor, and order status manager
- Homepage banner manager using public HTTPS image URLs (recommended 1600 × 600 / 8:3)
- Editable store tagline, WhatsApp contact, support email, payment instructions, and homepage announcement
- Restricted developer dashboard with disabled test-mode supplier registration
- PDO database layer, audit-log table, and MySQL schema/migration

## Quick start

1. Read [docs/SETUP.md](docs/SETUP.md).
2. Copy `.env.example` to `.env` and set your local database details.
3. For a fresh installation, import [database/install.sql](database/install.sql). For an existing database, back it up and run [database/upgrade_content_manager.sql](database/upgrade_content_manager.sql) once.
4. Create the first admin using the password-hash instructions in the setup guide.
5. Open `/index.php`; sign in at `/admin/login.php`.

## Important

This is a development foundation, not a deployed or production-tested automatic top-up platform. Supplier registration only stores supplier metadata; it does not call supplier APIs. Supplier-specific adapters, verified payment-gateway callbacks, direct image uploads, advanced staff permissions, and automated fulfillment still need implementation and testing. Supplier fulfillment must remain disabled until a supplier API is documented and payment has been verified server-side.

Keep the `.env` file private and never commit API keys, passwords, or customer data.