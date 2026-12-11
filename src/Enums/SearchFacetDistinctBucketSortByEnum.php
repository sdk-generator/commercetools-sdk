<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - ProductSearchFacetDistinctBucketSortBy
 */
enum SearchFacetDistinctBucketSortByEnum: string
{
    case Count = 'count';
    case Key = 'key';
}
