<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ProductSearchFacetDistinctValueLevel: string
{
    case Products = 'products';
    case Variants = 'variants';
}
