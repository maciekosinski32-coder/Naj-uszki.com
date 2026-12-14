# Open-source commerce scout — 2026-12-14

## Current project baseline

The repository currently contains a single static HTML storefront (`index.html`) and a minimal README. The page has a catalog, client-side filters, favorites, a cart drawer, account/profile UI, a local admin-style demo and a demo checkout form.

Important behavior verified in the current HTML/JavaScript:
- Checkout is explicitly demo-only: it writes orders to browser `localStorage`, clears the cart, and displays a message that the order was not sent to the seller or paid.
- Order history and admin statistics are local demo data, not a server-side order database or secure admin system.
- Account synchronization is disabled until Supabase URL/key placeholders are configured; local profile fields remain on the device.
- The current product/catalog state and demo stock/prices are browser-side. They are not authoritative inventory or pricing.
- No real payment gateway, backend order API, fulfillment integration or verified customer database was found in the inspected implementation.

This means the immediate gap is not another frontend component library: it is a verified commerce backend and an operational order/payment workflow. Do not present the current demo checkout as a live store checkout.

## Candidates

### thefrontkit/nextjs-ecommerce-starter
- Upstream: https://github.com/thefrontkit/nextjs-ecommerce-starter
- Code license: MIT; verified root LICENSE and package.json.
- Stack: Next.js 16, React 19, TypeScript, Tailwind CSS 4, shadcn/Base UI.
- Scope: storefront catalog, product listing/filtering, product details and cart. Upstream description explicitly says checkout, customer accounts, admin panel and backend are not included in the free storefront.
- Recommendation: useful only if the project is intentionally migrated from static HTML to Next.js. It does not solve payments/orders by itself. Review external image asset licenses and replace demo imagery before launch.

### spree/storefront
- Upstream: https://github.com/spree/storefront
- Code license: MIT; verified root LICENSE and package.json.
- Stack: Next.js 16, React 19, Spree Commerce 6 Store API, TypeScript SDK.
- Scope: storefront, variants, cart, checkout and customer flows backed by a separate Spree Commerce server. It is not a drop-in backend for the current static HTML.
- Recommendation: strongest full-commerce candidate if Naj-uszki is to become a transactional multi-product shop and the project accepts operating a Spree backend. This is a substantial architecture/hosting migration, not a drop-in library. Before adoption, verify current payment integrations and provider availability in Poland, delivery/shipping integrations, VAT/invoicing, returns, GDPR/cookies, stock administration and total operating cost.

## Related privacy hardening already in progress

The repository also has a separate draft PR #3: https://github.com/maciekosinski32-coder/Naj-uszki.com/pull/3. Its stated scope removes personal name/email/phone/address fields from the demo order flow, removes legacy customer objects from local demo records, adds a privacy regression check, and prevents Pages deployment on pull_request events. GitHub Actions run 49335363260 for head d8814dd1a2ed3dd873897b3eff700ca1efe90046 completed successfully: build and `Validate demo order privacy` passed; the deploy job was skipped as intended. PR #3 remains open and draft, so this fix is not yet merged or live.

## Spree platform notes (current docs/release check)

Spree's official changelog lists 6.0.7 dated 2026-11-27 and 6.0.6 dated 2026-11-23; the 6.0.6 release added first-party Adyen support, and 6.0.7 added Avalara AvaTax tax support and checkout/payment fixes. The official quickstart still requires explicit payment-method, tax and shipping-method configuration. Payment-provider availability is therefore not automatic merely by adopting the storefront; provider accounts, installed extensions, tax settings and shipping zones/calculators must be configured and tested for the Polish business setup.

## Recommended sequence

1. Decide whether Naj-uszki is a catalog/lead-generation page or a transactional shop.
2. If transactional, define product variants/SKUs, stock rules, delivery methods, returns, payment methods, invoices/VAT, customer accounts, order notifications and admin roles.
3. Prototype Spree in a separate branch/environment; do not replace the live static page until end-to-end order/payment/refund/shipping tests pass.
4. Keep secrets server-side; never put payment keys or backend credentials in HTML or client bundles.
5. Verify all images, fonts, product descriptions, brand assets, and data rights independently of the code license.
6. Remove or clearly label local-only demo account, stock, price, order history and admin features before any public transactional launch.

## Status

Research/documentation only. No external code, dependency, payment provider, customer data, or asset has been integrated. No live checkout or order processing has been verified.
