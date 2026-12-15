<?php

declare(strict_types=1);

namespace Anibalealvarezs\ApiDriverCore\Enums;

/**
 * Canonical cross-channel funnel stages.
 */
enum FunnelStage: string
{
    case TOFU = 'tofu';
    case MOFU = 'mofu';
    case BOFU = 'bofu';
    case RETENTION = 'retention';

    public function label(): string
    {
        return match ($this) {
            self::TOFU => 'Awareness (TOFU)',
            self::MOFU => 'Consideration / Activation (MOFU)',
            self::BOFU => 'Conversion (BOFU)',
            self::RETENTION => 'Retention / LTV',
        };
    }

    public function order(): int
    {
        return match ($this) {
            self::TOFU => 1,
            self::MOFU => 2,
            self::BOFU => 3,
            self::RETENTION => 4,
        };
    }

    /**
     * @return list<self>
     */
    public static function ordered(): array
    {
        return [
            self::TOFU,
            self::MOFU,
            self::BOFU,
            self::RETENTION,
        ];
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
