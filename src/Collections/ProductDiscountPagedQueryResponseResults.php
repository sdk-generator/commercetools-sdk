<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductDiscount;
use \TypedArray\TypedCollection;

final class ProductDiscountPagedQueryResponseResults extends TypedCollection
{
    protected ProductDiscount $type;
}
