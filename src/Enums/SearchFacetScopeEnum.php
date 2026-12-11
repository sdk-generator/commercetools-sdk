<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - ProductSearchFacetCountValue.Scope
 * - ProductSearchFacetDistinctValue.Scope
 * - ProductSearchFacetRangesValue.Scope
 * - ProductSearchFacetScopeEnum
 * - ProductSearchFacetStatsValue.Scope
 */
enum SearchFacetScopeEnum: string
{
    case All = 'all';
    case Query = 'query';
}
