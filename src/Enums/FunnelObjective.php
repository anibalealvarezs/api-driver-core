<?php

declare(strict_types=1);

namespace Anibalealvarezs\ApiDriverCore\Enums;

/**
 * Business objective for a cross-channel funnel (configured per Asset Group or Project default).
 */
enum FunnelObjective: string
{
    case SALES_REVENUE = 'sales_revenue';
    case LEAD_GENERATION = 'lead_generation';
    case TRAFFIC_ENGAGEMENT = 'traffic_engagement';
    case BRAND_AWARENESS = 'brand_awareness';
    case CUSTOM = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::SALES_REVENUE => 'Sales & Revenue',
            self::LEAD_GENERATION => 'Lead Generation',
            self::TRAFFIC_ENGAGEMENT => 'Traffic & Engagement',
            self::BRAND_AWARENESS => 'Brand Awareness',
            self::CUSTOM => 'Custom',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SALES_REVENUE => 'Optimize for purchases, orders, and revenue across commerce and payment channels.',
            self::LEAD_GENERATION => 'Optimize for qualified leads, form submissions, and signups.',
            self::TRAFFIC_ENGAGEMENT => 'Optimize for site sessions, engaged visits, and content interaction.',
            self::BRAND_AWARENESS => 'Optimize for reach, impressions, and top-of-funnel brand discovery.',
            self::CUSTOM => 'Custom funnel stage and conversion definitions via Asset Group configuration.',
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
