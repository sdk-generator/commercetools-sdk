<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSearchFacetResultBucketEntry;
use \TypedArray\TypedCollection;

final class ProductSearchFacetResultBucketEntryArray extends TypedCollection
{
    protected ProductSearchFacetResultBucketEntry $type;
}
