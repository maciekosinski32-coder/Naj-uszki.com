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

## Recommended sequence

1. Decide whether Naj-uszki is a catalog/lead-generation page or a transactional shop.
2. If transactional, define product variants/SKUs, stock rules, delivery methods, returns, payment methods, invoices/VAT, customer accounts, order notifications and admin roles.
3. Prototype Spree in a separate branch/environment; do not replace the live static page until end-to-end order/payment/refund/shipping tests pass.
4. Keep secrets server-side; never put payment keys or backend credentials in HTML or client bundles.
5. Verify all images, fonts, product descriptions, brand assets, and data rights independently of the code license.
6. Remove or clearly label local-only demo account, stock, price, order history and admin features before any public transactional launch.

## Status

Research/documentation only. No external code, dependency, payment provider, customer data, or asset has been integrated. No live checkout or order processing has been verified.
