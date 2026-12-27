# ACN STORE 2.0 — Enterprise Build Plan

## Project baseline
- Repository: `roshanbro12/acn-store`
- Base: existing `development` branch
- Working branch: `enterprise/acn-store-2.0`
- Stack: PHP + MySQL (retain compatibility with the existing custom-PHP hosting model)
- Currency and operating context: NPR / Nepal
- Existing code is a development foundation, not a production-ready automated fulfillment platform.

## Product goals
1. Make the customer purchase journey fast and understandable on mobile.
2. Keep catalog, package prices, banners, payment instructions, and support details editable by admins.
3. Provide trustworthy order status and customer order history.
4. Record payment evidence and verified gateway transactions separately from order status.
5. Fulfill only verified, eligible paid orders; prevent duplicate supplier submissions.
6. Give administrators sales, paid revenue, refunds, margins, and supplier performance reporting.
7. Give developers a restricted integration console with audit logs, test mode, health checks, and safe credential handling.

## Delivery phases

### Phase 0 — Audit and foundations
- Review current PHP files, SQL schema, payment adapters, authentication, and setup instructions.
- Preserve the existing development branch and work only on this branch.
- Define coding conventions, environment configuration, error handling, and test strategy.
- Confirm hosting PHP/MySQL versions before production deployment.

### Phase 1 — Customer experience
- Responsive gaming storefront, search, categories, featured games, package cards.
- Product detail and clear Player ID / Zone ID instructions per game.
- Short checkout with order summary, contact details, and payment selection.
- Customer order lookup/history and status timeline.
- Accessible forms, validation, clear error states, and mobile-first layout.

### Phase 2 — Commerce core
- Normalized catalog, game fields, package pricing, customers, orders, order items.
- Explicit order/payment/fulfillment state machines.
- Immutable order-price snapshots so later catalog price changes do not alter old orders.
- Unique public order references and idempotency keys.
- Refund, cancellation, and manual-review workflows.

### Phase 3 — Payments
- eSewa and Khalti adapters using official server-side verification.
- Payment attempts and ledger entries with gateway transaction identifiers.
- Verify amount, currency, order reference, signature/token, and final gateway status.
- Never trust browser redirects or screenshots as proof of payment.
- Keep test and live credentials separate; never commit secrets.

### Phase 4 — Supplier API / fulfillment
- Supplier registry with capability mapping, currency/cost, availability, and priority.
- Adapter interface per supplier; encrypted credentials outside source control.
- Queue-based fulfillment worker with retries, timeouts, idempotency, and dead-letter/manual review.
- Record request/response metadata with secrets and personal data redacted.
- Do not enable live supplier delivery until official API docs, credentials, and end-to-end tests are available.

### Phase 5 — Admin and developer consoles
- Role-based access: owner, admin, support, finance, developer (least privilege).
- Dashboard: orders, paid revenue, refunds, gross margin, pending fulfillment.
- Product/catalog editor, content/banner editor, order management, customer support tools.
- Developer console: supplier settings, API health, webhook logs, queue monitor, test tools.
- Audit trail for sensitive actions and configuration changes.

### Phase 6 — Quality, security, and release
- Automated tests for checkout, payment verification, duplicate callbacks, and fulfillment retries.
- CSRF protection, prepared SQL statements, output escaping, rate limits, secure sessions, password hashing.
- Upload validation, private storage for sensitive files, backups, restore drills, HTTPS.
- Staging acceptance testing and owner approval before production deployment.
- Rollback plan and documented migration steps.

## Release gates
- No production switch until database backup and staging verification are complete.
- No live payment until merchant credentials and gateway verification tests pass.
- No automatic supplier fulfillment until supplier API documentation and credentials are supplied and tested.
- Never store raw card data, passwords, OTPs, or gateway secrets in logs.
- Keep production secrets in hosting environment variables / secret manager, never Git.

## Existing ACN STORE catalog baseline
Use the latest user-provided catalog and pricing as seed data only after owner review. Product prices must remain editable in the admin panel. Do not invent supplier cost, profit, or availability.


## Approved visual direction
- Owner selected **Dark Gaming Premium** for ACN STORE 2.0.
- Visual system: deep navy/black surfaces, restrained purple highlights, readable light text, premium product cards, responsive mobile layout.
- Keep checkout clarity and accessibility ahead of decorative effects.
- Shared stylesheet `assets/style.css` updated on the enterprise branch. Existing storefront PHP routes and database-backed catalog remain in place.
