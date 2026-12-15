<?php

declare(strict_types=1);

namespace Anibalealvarezs\ApiDriverCore\Enums;

/**
 * Functional role a channel/driver plays within a cross-channel funnel.
 *
 * A single driver may declare multiple roles (e.g., Mailchimp as both
 * CRM_MESSAGING and COMMERCE_STORE).
 */
enum FunnelRole: string
{
    case PAID_MEDIA = 'paid_media';
    case ORGANIC_SOCIAL = 'organic_social';
    case ORGANIC_SEARCH = 'organic_search';
    case WEB_ANALYTICS = 'web_analytics';
    case PRODUCT_ANALYTICS = 'product_analytics';
    case LEAD_CAPTURE = 'lead_capture';
    case CRM_MESSAGING = 'crm_messaging';
    case COMMERCE_STORE = 'commerce_store';
    case PAYMENT_PROCESSOR = 'payment_processor';

    public function label(): string
    {
        return match ($this) {
            self::PAID_MEDIA => 'Paid Media',
            self::ORGANIC_SOCIAL => 'Organic Social',
            self::ORGANIC_SEARCH => 'Organic Search',
            self::WEB_ANALYTICS => 'Web Analytics',
            self::PRODUCT_ANALYTICS => 'Product Analytics',
            self::LEAD_CAPTURE => 'Lead Capture',
            self::CRM_MESSAGING => 'CRM & Messaging',
            self::COMMERCE_STORE => 'Commerce Store',
            self::PAYMENT_PROCESSOR => 'Payment Processor',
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
