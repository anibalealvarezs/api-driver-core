<?php

declare(strict_types=1);

namespace Anibalealvarezs\ApiDriverCore\Interfaces;

use Anibalealvarezs\ApiDriverCore\Enums\FunnelRole;

/**
 * Exposes channel-agnostic funnel capability metadata for a driver/channel.
 *
 * Drivers implementing this interface declare their functional funnel roles,
 * baseline stage signal mappings, campaign objective splitting support, and
 * Micro-Funnel identity bridge capabilities.
 *
 * Declared stage signals act as smart defaults that can be overridden dynamically
 * at read time by Asset Group `funnel_config` settings.
 */
interface FunnelCapabilityProviderInterface
{
    /**
     * Declares one or more funnel roles fulfilled by this driver.
     *
     * Multi-role drivers (e.g., Mailchimp acting as both CRM_MESSAGING and
     * COMMERCE_STORE) return all applicable roles.
     *
     * @return list<FunnelRole>
     */
    public static function getFunnelRoles(): array;

    /**
     * Declares baseline metric, entity, or query-intent signal mappings per funnel stage.
     *
     * Keys should be FunnelStage string values ('tofu', 'mofu', 'bofu', 'retention').
     *
     * Example structure:
     * [
     *     'tofu' => [
     *         'metrics' => ['impressions', 'reach'],
     *         'spend_metric' => 'spend',
     *     ],
     *     'mofu' => [
     *         'metrics' => ['clicks', 'landing_page_views'],
     *     ],
     *     'bofu' => [
     *         'metrics' => ['conversions', 'revenue'],
     *         'attribution_type' => 'platform_attributed',
     *     ],
     * ]
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getFunnelStageSignals(): array;

    /**
     * Whether this driver supports campaign-level objective splitting
     * (mapping platform campaign objectives to CanonicalCampaignObjective).
     */
    public static function supportsObjectiveSplitting(): bool;

    /**
     * Declares whether and how this driver participates in Micro-Funnel journey stitching.
     *
     * Example structure:
     * [
     *     'participates_in_journeys' => true,
     *     'identity_keys' => ['email_hash', 'client_id', 'utm_campaign'],
     *     'role' => 'touchpoint', // 'touchpoint' | 'conversion' | 'both' | 'none'
     * ]
     *
     * @return array<string, mixed>
     */
    public static function getIdentityBridgeCapabilities(): array;
}
