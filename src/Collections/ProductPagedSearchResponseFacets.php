<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSearchFacetResult;
use \TypedArray\TypedCollection;

final class ProductPagedSearchResponseFacets extends TypedCollection
{
    protected ProductSearchFacetResult $type;
}
