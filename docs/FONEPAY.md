# Fonepay payment module (Phase 1: online payment, manual delivery)

## Flow
1. Buyer places an order (status `unpaid`). The site POSTs `order_code` to `/pay/fonepay/start.php`.
2. `start.php` reads the amount from the database, creates a `payment_attempts` row with a unique PRN, and redirects to Fonepay with a signed request (HMAC-SHA512 DV).
3. Fonepay sends the buyer to `/pay/fonepay/return.php`. The handler:
   - matches the PRN to an `initiated` attempt,
   - checks PID, `PS=true`, `RC=successful` and that `P_AMT` equals the stored amount,
   - confirms directly with Fonepay's `verificationMerchant` endpoint,
   - marks the attempt and order paid once (duplicate callbacks change nothing),
   - sends the owner a Telegram alert, then you deliver by hand.
4. `cron/expire_attempts.php` (every 10 minutes) expires attempts older than 30 minutes. It does not cancel orders.

## Setup
1. Run `migrations/001_payment_attempts.sql` and add the `orders` columns listed at its top.
2. Copy `.env.example` to `.env` on the server and fill it in. **Never commit `.env`.**
3. Adjust the `orders` SQL in `src/Payments/Fonepay/Store.php` if your column names differ.
4. Test with Fonepay's **dev** credentials (`FONEPAY_ENV=dev`) before going live.
5. Run `php tests/run.php` (signature and parsing checks).

## Confirm against Fonepay's current documentation or sandbox before going live
- Request DV order `PID,MD,PRN,AMT,CRN,DT,R1,R2,RU` and verification DV order `PID,AMT,PRN,BID,UID` follow Fonepay's published spec and are covered by tests, but were not run against Fonepay's gateway.
- The callback field that carries BID (the module uses `BID`, falling back to `BC`) and the exact verification response format (the module expects XML with `<success>true</success>`).
- Whether your merchant account wants AMT with decimals (`800.00`, used here).
- Dev and live gateway URLs are set in `Config.php`.

## Not done yet
- Not tested against a real MySQL database or Fonepay sandbox.
- Buyer-facing "Pay with Fonepay" button and order status page.
- Automatic delivery (Phase 2) and eSewa/Khalti (Phase 3).
