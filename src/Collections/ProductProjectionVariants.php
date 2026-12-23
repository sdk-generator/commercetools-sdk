<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductVariant;
use \TypedArray\TypedCollection;

final class ProductProjectionVariants extends TypedCollection
{
    protected ProductVariant $type;
}
