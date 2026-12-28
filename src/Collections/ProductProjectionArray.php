<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductProjection;
use \TypedArray\TypedCollection;

final class ProductProjectionArray extends TypedCollection
{
    protected ProductProjection $type;
}
