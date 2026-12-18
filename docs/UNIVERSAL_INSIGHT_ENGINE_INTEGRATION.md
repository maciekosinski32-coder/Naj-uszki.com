# Universal Insight Engine (UIE) — e-commerce domain adapter

**Status: proposed integration contract. This document does not assert that the current website has a complete commerce backend, order system or live UIE integration.**

## Role
Naj-uszki.com is designated as a potential e-commerce vertical in the portfolio. UIE can provide shared evidence quality, workflow governance, analytics and evaluated learning. The project must retain its own commerce rules, catalog semantics, customer permissions and operational policies.

## Candidate evidence domains
Enable only the data sources that actually exist and are authorized:
- product catalog, variants, attributes and pricing;
- stock/inventory snapshots and supplier feeds;
- orders, fulfillment and returns;
- customer-support conversations and resolution outcomes;
- web analytics, funnel events and campaign attribution.

Every record must carry source, event time, ingestion time, schema version, entity key, transformation lineage and freshness/completeness metadata. Customer-identifying data stays tenant-scoped and must not enter cross-domain learning.

## Candidate UIE workflows
- detect conflicting product prices or stale inventory feeds;
- flag incomplete product records before publication;
- reconcile order-status evidence across authorized systems;
- summarize support issues with source citations and uncertainty;
- evaluate conversion experiments against a defined baseline.

No workflow may change prices, issue refunds, contact customers, publish content or alter stock without explicit product policy and required human approval.

## Cross-domain reuse
Potentially reusable patterns include source freshness checks, duplicate detection, conflict grouping, reversible workflow execution and evidence-backed QA. Do not transfer customer records, order histories, personal data, supplier secrets or e-commerce-specific pricing rules to other verticals.

## Acceptance gates
1. Confirm actual application architecture and connected data sources.
2. Define tenant/privacy and data-retention controls.
3. Build fixtures for stale prices, duplicate products and conflicting stock.
4. Verify read-only analysis before enabling write actions.
5. Test against a holdout dataset and compare with the current local baseline.
6. Require approval, audit trail and rollback for consequential changes.

## Current truth
This is a future-facing adapter specification. Mark capabilities as specified until the corresponding application integration, tests and deployment evidence exist.
