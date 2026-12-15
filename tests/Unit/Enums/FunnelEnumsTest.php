<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use Anibalealvarezs\ApiDriverCore\Enums\CanonicalCampaignObjective;
use Anibalealvarezs\ApiDriverCore\Enums\FunnelObjective;
use Anibalealvarezs\ApiDriverCore\Enums\FunnelRole;
use Anibalealvarezs\ApiDriverCore\Enums\FunnelStage;
use Anibalealvarezs\ApiDriverCore\Interfaces\FunnelCapabilityProviderInterface;
use PHPUnit\Framework\TestCase;

final class FunnelEnumsTest extends TestCase
{
    public function testFunnelObjectiveValuesAndMetadata(): void
    {
        $expected = [
            'sales_revenue',
            'lead_generation',
            'traffic_engagement',
            'brand_awareness',
            'custom',
        ];

        $this->assertSame($expected, FunnelObjective::values());

        foreach (FunnelObjective::cases() as $objective) {
            $this->assertNotEmpty($objective->label());
            $this->assertNotEmpty($objective->description());
        }
    }

    public function testFunnelStageOrderAndValues(): void
    {
        $this->assertSame(['tofu', 'mofu', 'bofu', 'retention'], FunnelStage::values());
        $this->assertSame(
            [FunnelStage::TOFU, FunnelStage::MOFU, FunnelStage::BOFU, FunnelStage::RETENTION],
            FunnelStage::ordered()
        );
        $this->assertSame(1, FunnelStage::TOFU->order());
        $this->assertSame(2, FunnelStage::MOFU->order());
        $this->assertSame(3, FunnelStage::BOFU->order());
        $this->assertSame(4, FunnelStage::RETENTION->order());
    }

    public function testFunnelRoleIncludesFutureAnalyticsAndPaymentRoles(): void
    {
        $values = FunnelRole::values();

        $this->assertContains('paid_media', $values);
        $this->assertContains('organic_social', $values);
        $this->assertContains('organic_search', $values);
        $this->assertContains('web_analytics', $values);
        $this->assertContains('product_analytics', $values);
        $this->assertContains('lead_capture', $values);
        $this->assertContains('crm_messaging', $values);
        $this->assertContains('commerce_store', $values);
        $this->assertContains('payment_processor', $values);
        $this->assertCount(9, $values);
    }

    public function testCanonicalCampaignObjectiveDefaultStageMapping(): void
    {
        $this->assertSame(FunnelStage::TOFU, CanonicalCampaignObjective::AWARENESS->defaultStage());
        $this->assertSame(FunnelStage::TOFU, CanonicalCampaignObjective::OTHER->defaultStage());
        $this->assertSame(FunnelStage::MOFU, CanonicalCampaignObjective::TRAFFIC->defaultStage());
        $this->assertSame(FunnelStage::MOFU, CanonicalCampaignObjective::ENGAGEMENT->defaultStage());
        $this->assertSame(FunnelStage::BOFU, CanonicalCampaignObjective::LEADS->defaultStage());
        $this->assertSame(FunnelStage::BOFU, CanonicalCampaignObjective::SALES->defaultStage());
        $this->assertSame(FunnelStage::BOFU, CanonicalCampaignObjective::APP_PROMOTION->defaultStage());
    }

    public function testFunnelCapabilityProviderInterfaceContract(): void
    {
        $driver = new class () implements FunnelCapabilityProviderInterface {
            public static function getFunnelRoles(): array
            {
                return [FunnelRole::CRM_MESSAGING, FunnelRole::COMMERCE_STORE];
            }

            public static function getFunnelStageSignals(): array
            {
                return [
                    FunnelStage::MOFU->value => ['metrics' => ['opens', 'clicks']],
                    FunnelStage::BOFU->value => ['metrics' => ['orders', 'revenue']],
                ];
            }

            public static function supportsObjectiveSplitting(): bool
            {
                return false;
            }

            public static function getIdentityBridgeCapabilities(): array
            {
                return [
                    'participates_in_journeys' => true,
                    'identity_keys' => ['email_hash'],
                    'role' => 'both',
                ];
            }
        };

        $this->assertCount(2, $driver::getFunnelRoles());
        $this->assertArrayHasKey('mofu', $driver::getFunnelStageSignals());
        $this->assertArrayHasKey('bofu', $driver::getFunnelStageSignals());
        $this->assertFalse($driver::supportsObjectiveSplitting());
        $this->assertTrue($driver::getIdentityBridgeCapabilities()['participates_in_journeys']);
    }
}
