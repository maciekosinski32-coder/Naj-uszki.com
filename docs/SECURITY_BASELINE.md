# Naj-uszki.com Security Baseline

**Version:** 1.0 · **Date:** 2026-12-30  
**Change type:** documentation-only policy proposal  
**Status:** proposed; verify the deployed host and WooCommerce runtime separately.

## Current trust boundary

The repository contains a static storefront and a separate WooCommerce theme. A static demo cart is not a payment checkout, customer account system or proof of a deployed WooCommerce backend. Keep those trust boundaries explicit. Do not collect or store card numbers, CVVs or payment credentials in static-site JavaScript, forms, logs or local storage.

## Static storefront controls

- Treat product names, descriptions, images, catalog CSV data and external supplier links as untrusted.
- Escape catalog content before inserting it into HTML. Prefer safe DOM text APIs over HTML-string insertion.
- Validate URL schemes and destinations; allow only expected `https:` destinations for external links and assets.
- External links opened in a new tab must use appropriate opener isolation.
- Do not store customer identity, authentication tokens or payment data in browser local storage.
- Keep demo actions clearly labelled as demonstrations until a real backend and payment provider are configured.
- Verify CSP and HTTP security headers on the actual deployed host. An HTML meta tag does not establish HSTS, secure cookie flags or every CSP directive.

## WooCommerce theme controls

Before the theme is used with a live store:
- Use WordPress nonces for state-changing form/AJAX actions and verify them server-side.
- Check user capabilities for every privileged action; a nonce is not authorization.
- Sanitize input and escape output at the final rendering context.
- Use prepared database queries; never concatenate request values into SQL.
- Validate uploads by type, size and safe destination; reject executable file uploads.
- Protect login, account, search and API endpoints with rate limits and abuse monitoring.
- Use secure, HttpOnly and SameSite cookies over TLS. Require MFA for administrators and remove unused privileged accounts.
- Keep WordPress core, theme and plugins updated; review plugin provenance and permissions.
- Use a supported payment provider's hosted/tokenized checkout. The site must not handle raw card data.
- Define customer-data retention, export/deletion and privacy-request handling.

## Operations and release

- Keep credentials in the hosting/platform secret store, never in the theme or committed environment files.
- Maintain tested backups for both database and uploads before enabling the live shop.
- Use separate staging and production environments with least-privilege administrator access.
- Verify TLS, redirects, CSP, HSTS, frame policy, content-type and referrer headers through live HTTP responses.
- Require exact-SHA tests and human approval before production deployment or enabling checkout.
- Keep security checks on pull requests separate from Pages deployment. A successful static build is not proof of WordPress, payment or hosting security.

## Required regression scenarios

- XSS strings and unsafe URL schemes in product names, descriptions and catalog imports.
- Unexpected file types, oversized uploads and path traversal in any upload path.
- CSRF attempts against all state-changing WordPress actions.
- Unauthorized user capability attempts on privileged routes.
- SQL metacharacters and malformed values against database-backed operations.
- Missing or invalid payment-provider configuration without fallback to local card collection.
- Cache, logs and browser storage do not expose customer data or credentials.

## Evidence and status

Use **VERIFIED**, **PARTIAL**, **GAP** or **UNKNOWN** per control. Include repository, exact SHA, file/line, tested host, command and limitations. Do not claim checkout, RLS, CSP, HSTS, secure cookies or backups are active without live evidence.

The current GitHub Pages workflow deploys static files from `main`; it does not verify a separate WooCommerce host or payment integration. The GitHub branch API reported `protected=false` for `main` on 2026-12-30; repository rulesets were not independently verified.

**This PR adds requirements only. It does not deploy the site, enable checkout, change DNS/headers, collect customer data or modify WordPress credentials.**
