<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Product;
use \TypedArray\TypedCollection;

final class ProductArray extends TypedCollection
{
    protected Product $type;
}
