<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - ProductSearchFacetCountLevelEnum
 * - ProductSearchFacetCountValue.Level
 * - ProductSearchFacetDistinctValue.Level
 * - ProductSearchFacetRangesValue.Level
 */
enum SearchFacetCountLevelEnum: string
{
    case Products = 'products';
    case Variants = 'variants';
}
