<?php

declare(strict_types=1);

namespace Tests\Unit\Classes;

use Anibalealvarezs\ApiDriverCore\Classes\FunnelTruthPriorityRegistry;
use Anibalealvarezs\ApiDriverCore\Enums\FunnelObjective;
use Anibalealvarezs\ApiDriverCore\Enums\FunnelRole;
use PHPUnit\Framework\TestCase;

final class FunnelTruthPriorityRegistryTest extends TestCase
{
    public function testSalesRevenueTruthPriorityPrefersPaymentAndCommerceOverPaidMedia(): void
    {
        $primary = FunnelTruthPriorityRegistry::resolvePrimaryRole(
            FunnelObjective::SALES_REVENUE,
            [FunnelRole::PAID_MEDIA, FunnelRole::WEB_ANALYTICS, FunnelRole::COMMERCE_STORE]
        );

        $this->assertSame(FunnelRole::COMMERCE_STORE, $primary);

        $primaryWithStripe = FunnelTruthPriorityRegistry::resolvePrimaryRole(
            FunnelObjective::SALES_REVENUE,
            [FunnelRole::COMMERCE_STORE, FunnelRole::PAYMENT_PROCESSOR, FunnelRole::PAID_MEDIA]
        );

        $this->assertSame(FunnelRole::PAYMENT_PROCESSOR, $primaryWithStripe);
    }

    public function testLeadGenerationTruthPriorityPrefersLeadCaptureOverWebAnalyticsAndPaidMedia(): void
    {
        $primary = FunnelTruthPriorityRegistry::resolvePrimaryRole(
            FunnelObjective::LEAD_GENERATION,
            [FunnelRole::PAID_MEDIA, FunnelRole::WEB_ANALYTICS, FunnelRole::LEAD_CAPTURE]
        );

        $this->assertSame(FunnelRole::LEAD_CAPTURE, $primary);
    }

    public function testTrafficEngagementTruthPriorityPrefersWebAnalytics(): void
    {
        $primary = FunnelTruthPriorityRegistry::resolvePrimaryRole(
            FunnelObjective::TRAFFIC_ENGAGEMENT,
            [FunnelRole::PAID_MEDIA, FunnelRole::ORGANIC_SEARCH, FunnelRole::WEB_ANALYTICS]
        );

        $this->assertSame(FunnelRole::WEB_ANALYTICS, $primary);
    }

    public function testResolvePrimaryRoleReturnsNullWhenNoRolesMatchObjective(): void
    {
        $primary = FunnelTruthPriorityRegistry::resolvePrimaryRole(
            FunnelObjective::TRAFFIC_ENGAGEMENT,
            [FunnelRole::PAYMENT_PROCESSOR, FunnelRole::COMMERCE_STORE]
        );

        $this->assertNull($primary);
    }

    public function testSortRolesByPriorityDeduplicatesAndOrdersCorrectly(): void
    {
        $sorted = FunnelTruthPriorityRegistry::sortRolesByPriority(
            FunnelObjective::SALES_REVENUE,
            [
                FunnelRole::PAID_MEDIA,
                FunnelRole::LEAD_CAPTURE, // unranked for sales_revenue
                FunnelRole::COMMERCE_STORE,
                FunnelRole::PAID_MEDIA, // duplicate
                FunnelRole::WEB_ANALYTICS,
            ]
        );

        $this->assertSame(
            [
                FunnelRole::COMMERCE_STORE,
                FunnelRole::WEB_ANALYTICS,
                FunnelRole::PAID_MEDIA,
                FunnelRole::LEAD_CAPTURE,
            ],
            $sorted
        );
    }

    public function testAllObjectivesHaveNonEmptyPriorityOrder(): void
    {
        foreach (FunnelObjective::cases() as $objective) {
            $order = FunnelTruthPriorityRegistry::getPriorityOrder($objective);
            $this->assertNotEmpty($order);
            $this->assertSame(0, FunnelTruthPriorityRegistry::getRoleRank($objective, $order[0]));
        }
    }
}
