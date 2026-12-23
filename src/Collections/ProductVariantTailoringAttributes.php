<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductTailoringAttribute;
use \TypedArray\TypedCollection;

final class ProductVariantTailoringAttributes extends TypedCollection
{
    protected ProductTailoringAttribute $type;
}
