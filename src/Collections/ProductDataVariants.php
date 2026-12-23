<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductVariant;
use \TypedArray\TypedCollection;

final class ProductDataVariants extends TypedCollection
{
    protected ProductVariant $type;
}
