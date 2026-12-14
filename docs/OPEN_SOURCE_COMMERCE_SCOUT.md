# Open-source commerce scout — 2026-12-14

## Current project baseline

The repository currently contains a single static HTML storefront (index.html) and a minimal README. The page advertises a premium fashion/accessories selection and contains catalog-style product cards and front-end cart/drawer UI. There is no package.json, package manager lockfile, identified backend, inventory database, order API, payment integration, or deployment build configuration in the inspected root paths.

This means the immediate gap is not another frontend component library: it is a verified commerce backend and an operational order/payment workflow.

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
- Scope: catalog, variants, cart, checkout, customer accounts, multi-region, payment-provider integrations and order-related flows, with a separate Spree backend requirement.
- Recommendation: strongest full-commerce candidate if Naj-uszki is to become a real multi-product shop and the project accepts operating a Spree backend. This is a substantial architecture/hosting migration, not a drop-in library. Evaluate total hosting/maintenance cost, payment provider availability in Poland, VAT/invoicing, shipping integrations, GDPR/cookies, and product/inventory administration before adoption.

## Recommended sequence

1. Define whether Naj-uszki is a catalog/lead-generation landing page or a transactional shop.
2. If transactional, define product variants/SKUs, stock rules, delivery methods, returns, payment methods, invoices/VAT, customer accounts, and order notifications.
3. Prototype Spree in a separate branch/environment; do not replace the live static page until end-to-end order/payment tests pass.
4. Keep secrets server-side; never put payment keys or backend credentials in HTML or client bundles.
5. Verify all images, fonts, product descriptions, brand assets, and data rights independently of the code license.

## Status

Research/documentation only. No external code, dependency, payment provider, customer data, or asset has been integrated. No live checkout or order processing has been verified.
