# ACN STORE setup guide

## Requirements
- PHP 8.1+ with PDO MySQL enabled
- MySQL 8+ or MariaDB
- Apache (XAMPP is suitable)

## Local installation
1. Clone the repository and place it in your web root, for example `htdocs/acn-store`.
2. Copy `.env.example` to `.env` and set the database values and `APP_URL`.
3. Import `database/install.sql` in phpMyAdmin or MySQL.
4. Open the project in a browser.

## Upgrade an existing installation
If the original ACN STORE database is already installed, back it up and run `database/upgrade_content_manager.sql` once. Do not run it repeatedly unless you have checked the migration first.

## Create the first administrator
Generate a password hash on your local machine:

```bash
php -r "echo password_hash('REPLACE_WITH_A_LONG_UNIQUE_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
```

Then insert the account using the generated hash:

```sql
INSERT INTO admins(username,password_hash,role)
VALUES('owner','PASTE_GENERATED_HASH_HERE','owner');
```

Open `/admin/login.php` and sign in. Do not use the example password as your real password.

## Main areas
- Storefront: `/index.php`
- Admin panel: `/admin/login.php`
- Products and prices: `/admin/products.php`
- Banners and store settings: `/admin/content.php`
- Developer mode: `/developer/index.php` (admin login required)
- Order tracking: `/track.php`

## Content manager
Admins can add, edit, show, hide, and delete homepage banners using public HTTPS image URLs. Recommended banner size is 1600 × 600 (8:3). Store tagline, WhatsApp number, support email, payment instructions, and homepage announcement are editable in the admin panel. The current banner manager uses image URLs; direct image-file uploads are not yet included.

## Banner image uploads
The admin banner manager accepts JPG, PNG, and WebP images up to 5 MB. Uploads are stored under `uploads/banners`; Apache rules block script execution in that folder. Ensure the web server can create/write this directory and keep it non-executable.

## eSewa and Khalti checkout setup
1. Back up the database. For an existing installation, run `database/upgrade_payments.sql` once. Fresh installs include these tables in `database/install.sql`.
2. Enable PHP cURL and ensure outbound HTTPS requests are allowed.
3. Obtain your own merchant credentials from eSewa and Khalti. Never use sample credentials or someone else's keys.
4. Set the following in the server-only `.env` file:
   - eSewa: `ESEWA_MODE=test`, `ESEWA_PRODUCT_CODE`, `ESEWA_SECRET_KEY`
   - Khalti: `KHALTI_MODE=test`, `KHALTI_SECRET_KEY`
5. Test with each provider's sandbox account, then switch the mode and credentials only after merchant approval and production testing.

The application verifies eSewa's signed callback and then checks eSewa's status API. Khalti's browser return is not trusted by itself; the server calls Khalti's lookup API and checks the payment reference and paisa amount. Only a verified payment marks an order as paid. A verified order is added to the fulfillment queue.

**Automatic supplier delivery is not active yet.** The queue is only a safe hand-off point. A supplier-specific adapter, supplier documentation/credentials, idempotency handling, retry policy, and end-to-end tests are still required before a worker can send a top-up.

## Important production checklist
- Set `APP_ENV=production`, `APP_DEBUG=false`, and `SESSION_SECURE=true` when HTTPS is enabled.
- Keep `.env` out of Git and restrict filesystem permissions.
- Use a dedicated MySQL user with only the required database permissions.
- Add HTTPS, backups, rate limiting, monitoring, and a tested restore procedure.
- Configure real payment verification before marking orders paid.
- Configure supplier adapters only from the supplier's official API documentation.
- Never fulfill an order until payment has been verified server-side.
- Test all supplier calls in sandbox first. This starter intentionally does not send real supplier requests.

## Current scope
The foundation includes storefront, order capture and tracking, admin authentication, product and price editing, order status management, homepage banner and store settings management, and a developer dashboard. Payment gateway and supplier-specific adapters, image-file upload workflow, advanced staff roles, and automated fulfillment still require provider details and further implementation/testing.
