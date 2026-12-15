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
- Developer mode: `/developer/index.php` (admin login required)
- Order tracking: `/track.php`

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
This is an initial functional foundation: storefront, order request capture, tracking, admin authentication, product/price editing, order status management, developer dashboard, and database schema. Payment gateway and supplier-specific adapters, image upload workflow, advanced roles, and automated fulfillment require provider details and further implementation/testing.
