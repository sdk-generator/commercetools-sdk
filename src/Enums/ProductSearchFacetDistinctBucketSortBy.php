<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ProductSearchFacetDistinctBucketSortBy: string
{
    case Count = 'count';
    case Key = 'key';
}
