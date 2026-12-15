# API Driver Core Memory
## Scope
- Package role: Abstraction (Core)
- Purpose: This package operates within the Abstraction (Core) layer of the APIs Hub SaaS hierarchy, providing core logic for all drivers.
- Dependency stance: Consumes `anibalealvarezs/api-client-skeleton` and serves all other drivers.
## Local working rules
- Consult `AGENTS.md` first for package-specific instructions.
- Use this `MEMORY.md` for repository-specific decisions, learnings, and follow-up notes.
- Use `D:\laragon\www\_shared\AGENTS.md` and `D:\laragon\www\_shared\MEMORY.md` for cross-repository protocols and workspace-wide learnings.
- Keep secrets, credentials, tokens, and private endpoints out of this file.
## Current notes
- Optional query_contract (2026-10-30): AggregationProfileNormalizer preserves driver-declared query policy verbatim; tenant validates scopes, metric rules and supported query modes before execution. GA4 is the initial consumer. Contract is optional/additive and does not change other driver reducers. Release alongside corresponding tenant executor; do not assume merely declaring a policy enforces it on older tenants.
- Shared driver foundation for orchestration and normalization helpers.
- Metric profile templates and the aggregation strategy registry should remain the canonical shared abstraction for drivers and orchestrator-side index planning.
- Cache strategy improvements should keep channel-config lookup resilient and cache key generation deterministic, including recursive normalization of nested payloads.
- Shared Phase 2 (aggregation profiles) has started in this package with base artifacts: `Interfaces\AggregationProfileProviderInterface`, `Classes\AggregationProfileNormalizer`, and `Classes\AggregationProfileTemplates`, plus focused unit coverage under `tests/Unit/Classes`.
- Aggregation profile normalization now canonicalizes filter operator aliases (e.g., `=`, `==`, `!=`, `<>`) into planner-compatible tokens (`eq`, `neq`, `is_null`, `is_not_null`) to avoid false `missing_profile_capability` fallbacks.
- Canonical metric equivalence Phase A is now in place for read-only aggregation resolution: `Interfaces\CanonicalMetricDictionaryProviderInterface` and `Classes\CanonicalMetricDefinitionRegistry` (including legacy alias normalization like `purchase_roas -> roas_purchase`) with focused unit coverage in `tests/Unit/Classes/CanonicalMetricDefinitionRegistryTest.php`.
- `CanonicalMetricDefinitionRegistry` now also exposes input-resolution metadata (`canonical`, `legacy_alias`, `deprecation`) so downstream resolvers can keep backward compatibility while flagging ambiguous requests like `actions` as deprecated instead of treating them as canonical.
- **Aggregation Profiles**: Added support for `default_filters` in `AggregationProfileTemplates`, enabling drivers to specify mandatory platform-specific filters agnostically.
- **Identity Resolution**: Standardized the `getPlatformEntityIdField()` contract across all drivers to facilitate agnostic identity extraction from channel data.
- **v1.17.0 Contracts**: Added `Interfaces\PreAggregationProviderInterface` for contract-driven 1-day event metric rollups, and `Interfaces\MultiAccountAuthProviderInterface` for managing multi-account credential structures agnostically across drivers.
- **Email & Messaging Canonical Metrics**: Added canonical metrics `sends`, `opens`, `bounces`, `unsubscribes`, and `orders`, along with aliases (`emails_sent`, `opens_total`, `bounces_total`, `orders_count`) to `CanonicalMetricDefinitionRegistry`.
- **Track 2 Phase 2.1 — Core Funnel Contracts**: Added channel-agnostic cross-channel funneling contracts: `Enums\FunnelObjective`, `Enums\FunnelStage`, `Enums\FunnelRole` (including `product_analytics` and `payment_processor`), `Enums\CanonicalCampaignObjective`, `Interfaces\FunnelCapabilityProviderInterface` (static capability provider supporting multi-role drivers, baseline stage signals, objective splitting, and identity bridge metadata), and `Classes\FunnelTruthPriorityRegistry` (role-based BOFU Source-of-Truth precedence per `FunnelObjective`), with unit tests in `tests/Unit/Enums/FunnelEnumsTest.php` and `tests/Unit/Classes/FunnelTruthPriorityRegistryTest.php`.


