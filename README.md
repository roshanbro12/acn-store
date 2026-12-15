# ACN STORE

A PHP 8.1+ / MySQL gaming top-up storefront starter for ACN STORE.

## Included in the development branch

- Customer storefront with active product catalog and NPR pricing
- Customer order request form and order-reference tracking
- Admin authentication with password hashing and session regeneration
- Admin dashboard, product/price editor, and order status manager
- Restricted developer dashboard for supplier/payment integration planning
- PDO database layer, CSRF protection, audit-log table, and MySQL schema
- Starter ACN STORE catalog prices based on the latest price list supplied in the project brief

## Quick start

1. Read [docs/SETUP.md](docs/SETUP.md).
2. Copy `.env.example` to `.env` and set your local database details.
3. Import [database/install.sql](database/install.sql).
4. Create the first admin using the password-hash instructions in the setup guide.
5. Open `/index.php`; sign in at `/admin/login.php`.

## Important

This is an initial functional foundation, not yet a production-ready automatic top-up platform. Supplier-specific API adapters, verified payment-gateway callbacks, image uploads, advanced staff permissions, and full automated fulfillment still need implementation and testing. No real supplier credentials or payment secrets are included. Orders must not be sent to a supplier until payment has been verified server-side.

Keep the `.env` file private and never commit API keys, passwords, or customer data.
