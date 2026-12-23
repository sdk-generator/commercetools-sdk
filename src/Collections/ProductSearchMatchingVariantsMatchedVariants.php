<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSearchMatchingVariantEntry;
use \TypedArray\TypedCollection;

final class ProductSearchMatchingVariantsMatchedVariants extends TypedCollection
{
    protected ProductSearchMatchingVariantEntry $type;
}
