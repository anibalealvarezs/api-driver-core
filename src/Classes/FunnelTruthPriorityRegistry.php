<?php

declare(strict_types=1);

namespace Anibalealvarezs\ApiDriverCore\Classes;

use Anibalealvarezs\ApiDriverCore\Enums\FunnelObjective;
use Anibalealvarezs\ApiDriverCore\Enums\FunnelRole;

/**
 * Role-based BOFU Source-of-Truth priority rules per FunnelObjective.
 *
 * Used by the Agnostic Funneling Engine to prevent double-counting at BOFU:
 * the highest-priority connected role serves as the primary BOFU Source of Truth,
 * while lower-priority roles (such as paid_media platform-attributed conversions)
 * remain available as secondary context.
 */
final class FunnelTruthPriorityRegistry
{
    /**
     * Ordered list of FunnelRoles from highest to lowest BOFU truth priority per objective.
     *
     * @return list<FunnelRole>
     */
    public static function getPriorityOrder(FunnelObjective $objective): array
    {
        return match ($objective) {
            FunnelObjective::SALES_REVENUE => [
                FunnelRole::PAYMENT_PROCESSOR,
                FunnelRole::COMMERCE_STORE,
                FunnelRole::WEB_ANALYTICS,
                FunnelRole::PRODUCT_ANALYTICS,
                FunnelRole::CRM_MESSAGING,
                FunnelRole::PAID_MEDIA,
                FunnelRole::ORGANIC_SEARCH,
                FunnelRole::ORGANIC_SOCIAL,
            ],
            FunnelObjective::LEAD_GENERATION => [
                FunnelRole::LEAD_CAPTURE,
                FunnelRole::CRM_MESSAGING,
                FunnelRole::WEB_ANALYTICS,
                FunnelRole::PRODUCT_ANALYTICS,
                FunnelRole::PAID_MEDIA,
                FunnelRole::ORGANIC_SEARCH,
                FunnelRole::ORGANIC_SOCIAL,
            ],
            FunnelObjective::TRAFFIC_ENGAGEMENT => [
                FunnelRole::WEB_ANALYTICS,
                FunnelRole::PRODUCT_ANALYTICS,
                FunnelRole::ORGANIC_SEARCH,
                FunnelRole::ORGANIC_SOCIAL,
                FunnelRole::CRM_MESSAGING,
                FunnelRole::PAID_MEDIA,
            ],
            FunnelObjective::BRAND_AWARENESS => [
                FunnelRole::WEB_ANALYTICS,
                FunnelRole::ORGANIC_SOCIAL,
                FunnelRole::ORGANIC_SEARCH,
                FunnelRole::PAID_MEDIA,
                FunnelRole::PRODUCT_ANALYTICS,
            ],
            FunnelObjective::CUSTOM => [
                FunnelRole::PAYMENT_PROCESSOR,
                FunnelRole::COMMERCE_STORE,
                FunnelRole::LEAD_CAPTURE,
                FunnelRole::WEB_ANALYTICS,
                FunnelRole::PRODUCT_ANALYTICS,
                FunnelRole::CRM_MESSAGING,
                FunnelRole::PAID_MEDIA,
                FunnelRole::ORGANIC_SEARCH,
                FunnelRole::ORGANIC_SOCIAL,
            ],
        };
    }

    /**
     * Returns the 0-based priority rank for a role under an objective (lower = higher priority),
     * or null if the role is not ranked for that objective's BOFU truth.
     */
    public static function getRoleRank(FunnelObjective $objective, FunnelRole $role): ?int
    {
        $order = self::getPriorityOrder($objective);
        $index = array_search($role, $order, true);

        return $index === false ? null : (int) $index;
    }

    /**
     * Resolves the single highest-priority BOFU Source-of-Truth role from the available roles.
     *
     * @param array<int, FunnelRole> $availableRoles
     */
    public static function resolvePrimaryRole(FunnelObjective $objective, array $availableRoles): ?FunnelRole
    {
        $bestRole = null;
        $bestRank = null;

        foreach ($availableRoles as $role) {
            if (!$role instanceof FunnelRole) {
                continue;
            }

            $rank = self::getRoleRank($objective, $role);
            if ($rank === null) {
                continue;
            }

            if ($bestRank === null || $rank < $bestRank) {
                $bestRank = $rank;
                $bestRole = $role;
            }
        }

        return $bestRole;
    }

    /**
     * Sorts a list of roles from highest to lowest BOFU truth priority.
     * Unranked roles are preserved after ranked roles in their original relative order.
     *
     * @param array<int, FunnelRole> $roles
     * @return list<FunnelRole>
     */
    public static function sortRolesByPriority(FunnelObjective $objective, array $roles): array
    {
        $unique = [];
        foreach ($roles as $role) {
            if ($role instanceof FunnelRole && !in_array($role, $unique, true)) {
                $unique[] = $role;
            }
        }

        usort($unique, static function (FunnelRole $a, FunnelRole $b) use ($objective): int {
            $rankA = self::getRoleRank($objective, $a) ?? PHP_INT_MAX;
            $rankB = self::getRoleRank($objective, $b) ?? PHP_INT_MAX;

            return $rankA <=> $rankB;
        });

        return array_values($unique);
    }
}
