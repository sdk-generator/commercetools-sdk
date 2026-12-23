<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductDiscount;
use \TypedArray\TypedCollection;

final class ProductDiscountPagedQueryResponseResults extends TypedCollection
{
    protected ProductDiscount $type;
}
