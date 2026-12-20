# Open-source commerce scout — 2026-12-14

## Current project baseline

The repository currently contains a static HTML storefront (`index.html`) plus product pages, planning notes and a WooCommerce theme draft. The main storefront has a catalog, client-side filters, favorites, a cart drawer, account UI, a local admin-style demo and a demo checkout form.

Important behavior verified in the inspected implementation:
- Checkout is demo-only: it writes orders to browser `localStorage`, clears the cart, and displays a message that the order was not sent to the seller or paid.
- Order history and admin statistics are local demo data, not a server-side order database or secure admin system.
- Supabase URL/key are placeholders. Account sync is inactive until a real project is configured.
- The current product/catalog state and demo stock/prices are browser-side. They are not authoritative inventory or pricing.
- No live payment gateway, backend order API, fulfillment integration or verified customer database is active.

Do not present the current demo checkout as live order processing. The immediate gap is a verified commerce backend and an operational order/payment workflow, not another frontend component library.

## Candidates

### thefrontkit/nextjs-ecommerce-starter
- Upstream: https://github.com/thefrontkit/nextjs-ecommerce-starter
- Code license: MIT; verified root LICENSE and package.json in the prior scout.
- Stack: Next.js 16, React 19, TypeScript, Tailwind CSS 4, shadcn/Base UI.
- Scope: storefront catalog, product listing/filtering, product details and cart. Upstream description says checkout, customer accounts, admin panel and backend are not included in the free storefront.
- Recommendation: useful only if the project is intentionally migrated from static HTML to Next.js. It does not solve payments/orders by itself. Review external image asset licenses and replace demo imagery before launch.

### spree/storefront + spree/spree
- Storefront upstream: https://github.com/spree/storefront
- Backend upstream: https://github.com/spree/spree
- Storefront code license: MIT; backend/core license: BSD 3-Clause. These are separate license scopes.
- Storefront: Next.js 16, React 19, TypeScript and Spree Store API; includes catalog, variants, cart, checkout and customer flows, but requires a separate Spree backend.
- Backend: Spree 6.1.0 is the latest release verified in the official changelog at this research date (released 2026-12-11). It provides a full commerce backend, admin, Store API, payment sessions, markets, order management, stock and fulfillment capabilities.
- Recommendation: strongest full-commerce candidate if Naj-uszki is to become a transactional multi-product shop and the project accepts a separately operated backend. This is a substantial migration, not a drop-in library. The official scaffold expects Node.js 24+ and Docker; the Next.js storefront can also run separately against an existing Spree 6 backend.

## Spree 6.1 payment-provider findings

### Important version correction
The standalone repository `spree/spree_stripe` explicitly states that it contains the Spree 5 version. The Spree 6 provider moved into the `spree/spree` monorepo under `spree/providers/stripe`. Do not install the older standalone branch into a Spree 6 application without an explicit compatibility check.

### Stripe
- Spree 6 provider code: https://github.com/spree/spree/tree/main/spree/providers/stripe
- The monorepo README explicitly lists Przelewy24, bank transfers, cards, Apple Pay and Google Pay. The provider gemspec declares MIT and uses the same Spree version as `spree_core`.
- Stripe advertises both Przelewy24 and BLIK for customers in Poland. Its public method pages show P24 presentment in PLN/EUR and BLIK in PLN.
- **Critical P24 merchant eligibility change:** Stripe's P24 onboarding guidance says that for applications on or after 2026-08-06, sole traders, individuals and equivalent entity types are not supported. The business must be established in the EEA or Switzerland, be merchant of record, and have a public website with product/pricing information, legal business details and refund/privacy policy links. P24 activation is subject to review and is not guaranteed. Check the actual seller's legal entity before designing checkout around P24.
- The Spree 6 Stripe provider README explicitly names P24 but does not explicitly name BLIK. Therefore Stripe BLIK availability at platform level must not be confused with verified BLIK rendering in this specific Spree checkout; test the payment-session flow in sandbox before promising it.

### Adyen
- Spree 6 provider code: https://github.com/spree/spree/tree/main/spree/providers/adyen
- The provider uses Adyen Sessions/Drop-in and Spree's payment-session API. Its gemspec declares MIT and requires Ruby >= 3.3.
- Adyen's online BLIK documentation confirms Poland (PL) and PLN; its Customer Area documentation lists BLIK as directly configurable without a local-entity requirement. Adyen also lists Polish online banking.
- This is a promising route for a Polish BLIK checkout, but do not assume that every local method is visible in the Spree storefront by default. Verify merchant-account enablement, the Adyen Drop-in method list, sandbox authorization, webhooks, refunds and failure paths before release.

### Legacy Przelewy24 gems
- Repositories found include https://github.com/goodylabs/spree_przelewy24 and forks such as https://github.com/btolarz/spree_przelewy24.
- Their README describes compatibility as Spree >= 1.0 and references 2011–2012-era code and setup. The legacy BSD-style license is not an indicator of Spree 6 compatibility.
- Do not install these extensions directly into Spree 6. Prefer the maintained Spree 6 Stripe provider if the merchant is eligible for P24, or build/commission a current adapter against Spree's Payment Provider SDK only after validating provider terms and webhook behavior.

## Related privacy hardening in progress

Draft PR #3: https://github.com/maciekosinski32-coder/Naj-uszki.com/pull/3.
- Removes personal name/email/phone/address fields from the demo order flow and deactivates the local profile capture.
- Removes legacy `customer` objects from local demo orders when they are read.
- The privacy test now executes the actual sanitization function with mocked `localStorage`, verifies that old personal data is removed and persisted, verifies safe order fields remain, and fails closed on malformed/non-array storage.
- GitHub Actions run 49403934678 for head `96f973fb71ce2e0f3f7d678ed6aff505969849cb` completed successfully. Log output: `Demo order privacy QA: static checks and runtime sanitization passed.`
- Workflow permissions were narrowed: the build job has contents/pages read only; Pages write and OIDC token permissions are limited to the deploy job. On this PR the deploy job was skipped, as intended.
- PR #3 remains open and Draft. No merge or production deployment has occurred; the change is not live on `main`.

## Recommended sequence

1. Decide whether Naj-uszki is a catalog/lead-generation page or a transactional shop.
2. If transactional, define product variants/SKUs, stock rules, delivery methods, returns, payment methods, invoices/VAT, customer accounts, order notifications and admin roles.
3. Before choosing P24, confirm the legal form of the entity that will actually sell and receive the money. For P24 onboarded after 2026-08-06, sole traders/individuals are excluded by Stripe's stated requirements.
4. Prototype Spree 6.1 in a separate branch/environment; test the exact selected Polish payment methods in provider sandbox, including successful/failed payments, duplicate webhooks, delayed confirmation, refunds and order-state reconciliation.
5. Verify delivery providers, VAT/invoicing, returns, GDPR/cookies, stock administration and total hosting/maintenance cost.
6. Keep secret keys server-side; never put payment keys or backend credentials in HTML or client bundles.
7. Verify all images, fonts, product descriptions, brand assets, and data rights independently of the code license.
8. Remove or clearly label local-only demo account, stock, price, order history and admin features before any public transactional launch.

## Status

Research/documentation only. No external commerce code, dependency, payment provider, customer data or asset has been integrated. No live checkout or order processing has been verified.


## Spree 6.1 shipping and InPost findings

### What Spree provides out of the box
- Spree 6.1.0 includes the optional `spree_easypost` provider. Its MIT gemspec requires Ruby >= 3.2 and the EasyPost Ruby SDK ~> 7.0; it is version-aligned with `spree_core`.
- The official EasyPost integration handles live checkout rates, buying/refunding labels, customs declarations and tracking updates by signed webhook. It is an address-delivery provider and is not, by itself, the InPost Paczkomat pickup-point selector.
- EasyPost's carrier guide was searched for the literal carrier name `InPost`; no matching entry was found. This is not proof that no private/negotiated integration exists, but there is no verified public basis here to promise InPost-through-EasyPost support.
- Spree 6.1 has a separate `pickup_point` fulfillment type and API endpoints for nearby pickup points. Its official fulfillment docs explicitly state that Spree ships no third-party pickup-point provider: an extension must register one. The provider returns a point option that is validated and frozen into the fulfillment.

### Direct InPost route
- InPost's current developer portal describes Geowidget as an embeddable map/selector for pickup points; it can return a chosen point into an external checkout. The current global portal says the global Geowidget should be implemented with Global APIs, not deprecated domestic parcel-creation APIs.
- InPost's Polish business integration page describes ShipX as the route for integrating a shop with courier and Paczkomat services; it exposes access credentials and supports shipment creation, labels, service/rate information and tracking/status data.
- The likely architecture for Naj-uszki is a first-party Spree extension, not an old Spree plugin: (1) a pickup-point provider backed by InPost Geowidget / the supported pickup-points API; (2) a fulfillment provider for parcel creation, label retrieval, cancellation/refund lifecycle and tracking webhooks; (3) a rate provider only if live ShipX rate quotation is required at checkout. Keep tokens server-side, validate the selected external point again on the backend, persist only the required pickup-point snapshot on the fulfillment, and verify webhook authenticity and idempotency.
- Do not silently substitute a generic courier flat-rate for Paczkomat delivery. Model it as a distinct `pickup_point` method and persist the selected point identifier and address snapshot with the order.

### Legacy InPost repositories rejected
- Search results include `alucardo/spree_inpost_integration` and forks. The inspected canonical gemspec declares `spree_core ~> 3.0.1`, Ruby >= 2.0; other forks declare Spree 3.4 or 3.7. These are not Spree 6.1-compatible.
- The inspected README is minimal and includes test-account credentials in public text. Do not reuse those credentials; assume they are public test-only credentials and not suitable for merchant production access.
- The inspected LICENSE carries an unresolved placeholder copyright holder (`[name of plugin creator]`). Treat the ownership/attribution as unresolved and seek upstream clarification before copying or adapting substantial code.
- Decision: do not install or copy these repositories. Use the Spree 6.1 provider contracts and current InPost developer APIs to build a clean adapter only after sandbox tests and legal review.

### Validation gates before any shipping launch
1. Confirm the InPost business account, ShipX access, applicable contract/pricing and production token.
2. Validate a selected locker against the provider server-side; reject unknown, closed or unsupported point types.
3. Test quote/checkout, parcel create, label download, cancellation, refund eligibility, pickup-point changes, duplicate and out-of-order webhooks, tracking states, and API outage behavior.
4. Verify the store handles address delivery and pickup-point delivery distinctly in the cart, order confirmation, packing workflow, returns and customer emails.
5. Keep real customer addresses and tokens out of logs, fixtures, demo storage and public repositories.


## Competitor capability review — 2026-12-15

### Current commerce UX evidence

Official Shopify's 2026 beauty-commerce review highlights product-page transparency, ingredient details, clear returns/refunds, search and filters, genuine reviews/UGC, educational content, bundles and loyalty as recurring patterns:
- https://www.shopify.com/enterprise/blog/best-beauty-ecommerce-sites

Current Shopify App Store product-finder listings demonstrate a more specific pattern than a generic quiz: conditional questions, ranked product matches, explanations of which answers each product satisfies, side-by-side comparison and add-to-cart actions:
- https://apps.shopify.com/c108-product-finder
- https://apps.shopify.com/lantern-ai-quiz-builder

These are vendor/app-store capability claims, not independent evidence that a quiz will improve this store's conversion rate. Some implementations capture email/phone or require paid plans; those behaviours are not appropriate for the current privacy and cost constraints.

### Verified gap in the current Naj-uszki storefront

Inspection of main at 8f680c04638313e3c95b96c1a3c7d532e5dd494f found:
- The visible storefront currently defines six client-side product concepts in its products array.
- Their current prices are 0; the cards are not an authoritative live catalog.
- The separate 50-row CSV is a product-planning/import template, not proof of stock, supplier authorization, product authenticity, or available variants.
- Existing category buttons, text search, sorting and favorites already cover basic discovery. A product-finder quiz would be a new interaction, but it would currently recommend from an incomplete concept catalog.

### Decision: defer quiz implementation; accept the pattern for a later release

Do not add an interactive product quiz or recommendation scoring to the public storefront yet. With six concept products, zero prices and unverified supplier/brand rights, recommendations could imply real availability or suitability that has not been established. A recommendation quiz also should not collect contact details or infer health/skin conditions.

Revisit after a real, rights-cleared catalog is approved. At that point, implement a privacy-minimal, client-side finder with:
1. Category/use-case selection based only on verified product attributes.
2. Optional style/fit preferences only where the product data supports them.
3. Transparent match reasons and explicit why-this-item explanations.
4. Side-by-side comparison and links to product details.
5. No email, phone, address, selfie, health data, or persistent answer storage.
6. No medical/diagnostic claims and no recommendation of unavailable or unverified SKUs.
7. Regression tests proving that answers remain local/in-memory and do not enter localStorage, analytics or network requests.

### Immediate priority remains privacy and catalog truth

PR #3 is the highest-priority safe product change because it removes unnecessary personal-data collection from a non-transactional demo. Keep it separate from feature additions and do not merge or deploy without the repository owner's release approval. A live catalog, pricing, supplier provenance, image/content rights, returns and fulfillment must be verified before any conversion feature is allowed to imply that products can be purchased.