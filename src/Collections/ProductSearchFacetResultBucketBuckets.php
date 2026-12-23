<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductSearchFacetResultBucketEntry;
use \TypedArray\TypedCollection;

final class ProductSearchFacetResultBucketBuckets extends TypedCollection
{
    protected ProductSearchFacetResultBucketEntry $type;
}
