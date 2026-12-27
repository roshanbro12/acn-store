# ACN STORE 2.0 — Enterprise migration

This migration is additive. It creates new `acn_*` tables and seeds three game identities. It does not modify, rename, or delete existing ACN STORE tables or order records.

## Before running
1. Do not run this on the live website first.
2. Export a full MySQL backup and verify that the backup can be restored.
3. Import the current project into a staging/local database.
4. Confirm the PHP and MySQL/MariaDB versions.
5. Apply this SQL only to the staging copy and inspect the created tables.

## Apply
Run `database/enterprise_001_core.sql` using phpMyAdmin or the MySQL CLI against the staging `acn_store` database.

## Important implementation notes
- All new package prices and payment amounts use integer paisa fields (NPR × 100) to avoid floating-point arithmetic.
- Existing legacy `orders`, `products`, `payments`, and `fulfillment_jobs` remain untouched.
- New payment attempts, ledger entries, event history, webhook inbox, idempotency records, supplier profiles, and fulfillment attempts are separate enterprise tables.
- Supplier credentials are represented only by a secret reference. Never store raw API keys in SQL, PHP source, logs, or Git.
- The migration does not activate supplier integrations or process any live payments.
- Catalog prices are intentionally not seeded. The owner must approve the live catalog migration to avoid overwriting or silently changing published prices.

## Rollback
Because this migration is additive and creates empty module tables plus three game identity rows, do not run destructive DROP statements automatically. If rollback is required, first confirm that no new application code or order records depend on these tables, export the affected data, and have an authorized developer prepare a reviewed rollback script.
