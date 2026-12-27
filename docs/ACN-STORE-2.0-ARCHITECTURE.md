# ACN STORE 2.0 — Technical Architecture

## Architecture principles
- Modular custom PHP application with a clear separation between HTTP controllers, domain services, repositories, payment adapters, supplier adapters, and views.
- MySQL as the transactional source of truth.
- Server-rendered pages with progressive enhancement for a fast, accessible mobile experience.
- Background CLI workers for payment reconciliation and supplier fulfillment; never run long supplier calls inside a customer checkout request.
- All monetary values stored as integer minor units (NPR paisa) or a documented decimal strategy; never use floating-point arithmetic for money.

## Suggested modules
- Identity & Access: customers, admin users, roles, permissions, sessions, password reset.
- Catalog: games, regions, products, packages, price history, required player fields.
- Checkout: carts/order drafts, immutable order items, customer contact, order reference.
- Payments: payment attempts, gateway callbacks, verification, ledger, refunds.
- Fulfillment: supplier registry, routing rules, jobs, attempts, delivery receipts, manual review.
- Content: banners, homepage sections, FAQs, announcements, support channels.
- Reporting: paid revenue, refunds, net sales, order counts, margins, provider performance.
- Platform: settings, audit logs, webhook inbox, job queue, health checks.

## Core state models
- Order: pending_payment -> paid -> processing -> completed; alternate states include payment_failed, cancelled, refunded, partially_refunded, and manual_review.
- Payment attempt: initiated -> pending -> verified / failed / expired / reversed.
- Fulfillment job: queued -> submitted -> succeeded; alternate states include retry_wait, failed, and manual_review.
- State changes must be validated by server-side services and recorded with actor, timestamp, and reason.

## Data integrity requirements
- Unique public order reference.
- Unique idempotency key for each checkout submission.
- Unique gateway transaction ID where supplied.
- Unique supplier request/idempotency ID per fulfillment job.
- Store order item name, package, quantity, and unit price snapshots.
- Store payment and supplier cost records separately; refunds must be represented explicitly.
- Use database transactions around order creation, payment ledger updates, and job enqueueing.

## Security requirements
- PDO prepared statements and strict input validation.
- CSRF tokens for state-changing web requests.
- Secure, HttpOnly, SameSite cookies; Secure flag in production.
- Session ID rotation after login and privilege changes.
- Password hashing with PHP password_hash/password_verify.
- Role and permission checks on every admin/developer route.
- Rate limiting for login, checkout, tracking, and webhook endpoints.
- Verify webhook signatures and gateway status server-to-server.
- Redact credentials, tokens, and unnecessary personal data from logs.
- Validate uploads by MIME, extension, size, and generated filename; store outside executable web paths where possible.
- No secrets committed to Git; use environment configuration.

## Operational requirements
- HTTPS-only production deployment.
- Database backup before every migration and tested restore procedure.
- Staging environment with test gateway credentials.
- Structured logs, audit events, queue visibility, and health checks.
- Documented deployment, migration, rollback, and incident response procedures.

## Current constraints
The existing repository describes itself as a development foundation. Supplier API automation is not yet connected. Live supplier fulfillment must remain disabled until ACN STORE selects a supplier and provides official API documentation and credentials. Existing payment adapters require merchant credentials and end-to-end verification before production use.
