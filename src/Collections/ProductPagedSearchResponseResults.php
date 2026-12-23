<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSearchResult;
use \TypedArray\TypedCollection;

final class ProductPagedSearchResponseResults extends TypedCollection
{
    protected ProductSearchResult $type;
}
