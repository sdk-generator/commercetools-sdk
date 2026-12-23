<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ProductSearchFacetDistinctValueScope: string
{
    case All = 'all';
    case Query = 'query';
}
