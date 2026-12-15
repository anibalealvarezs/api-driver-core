<?php

declare(strict_types=1);

namespace Anibalealvarezs\ApiDriverCore\Enums;

/**
 * Cross-channel normalized campaign objective used for campaign-level funnel stage splitting.
 */
enum CanonicalCampaignObjective: string
{
    case AWARENESS = 'awareness';
    case TRAFFIC = 'traffic';
    case ENGAGEMENT = 'engagement';
    case LEADS = 'leads';
    case SALES = 'sales';
    case APP_PROMOTION = 'app_promotion';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::AWARENESS => 'Awareness',
            self::TRAFFIC => 'Traffic',
            self::ENGAGEMENT => 'Engagement',
            self::LEADS => 'Leads',
            self::SALES => 'Sales',
            self::APP_PROMOTION => 'App Promotion',
            self::OTHER => 'Other',
        };
    }

    /**
     * Default funnel stage when splitting paid campaigns by canonical objective.
     */
    public function defaultStage(): FunnelStage
    {
        return match ($this) {
            self::AWARENESS, self::OTHER => FunnelStage::TOFU,
            self::TRAFFIC, self::ENGAGEMENT => FunnelStage::MOFU,
            self::LEADS, self::SALES, self::APP_PROMOTION => FunnelStage::BOFU,
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
