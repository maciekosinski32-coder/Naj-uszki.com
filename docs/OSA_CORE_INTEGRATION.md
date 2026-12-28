# Naj-uszki.com → OSA Ecosystem Core

## Status

The adapter is implemented in the WooCommerce theme, but the public site is still a static storefront demo. It is not live until WordPress and WooCommerce are installed and configured. The integration is disabled by default.

## Data flow

When WooCommerce marks an order as completed, the theme schedules a WP-Cron event. The background callback sends one event to OSA Core:

- source engine: `naj-uszki`
- event type: `commerce.order.completed`
- classification: `internal`
- payload: HMAC-SHA256 order reference and aggregate item quantity only

The event excludes customer name, email, phone, postal address, product names/IDs, unit prices, order total, payment method, shipping details and raw order content. The order reference is keyed with the WordPress auth salt; the raw order ID is never transmitted. Delivery is best-effort and does not change order processing.

## Server configuration

Set these values only in the WordPress/PHP server environment:

- `OSA_CORE_EVENTS_ENABLED=true`
- `OSA_CORE_URL=https://osa-ecosystem-core-production.up.railway.app`
- `OSA_CORE_ENGINE_TOKEN=<unique token for naj-uszki>`

The corresponding `naj-uszki` engine token in OSA Core must explicitly allow the `internal` classification. The example Core configuration in MigOsaWeb includes a placeholder for this scope; no production token is included in Git.

## Verification

Run:

```bash
php -l woocommerce-theme/najeuszki-store/inc/osa-core.php
php tests/test-osa-core-integration.php
```

The test stubs WordPress and WooCommerce APIs and checks opt-in behaviour, deferred dispatch, TLS-only remote call, internal classification, hashed order identity and absence of customer/address/price fields.

## Activation gate

Do not enable the bridge before:
1. WordPress + WooCommerce are installed on the intended domain.
2. A unique `naj-uszki` engine token is stored in the PHP host secret manager and registered in OSA Core with `allowedClassifications: ["public", "internal"]`.
3. The theme is deployed and the PHP test plus a controlled test order are verified.
