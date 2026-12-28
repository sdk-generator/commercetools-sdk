<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CartDiscount;
use \TypedArray\TypedCollection;

final class CartDiscountArray extends TypedCollection
{
    protected CartDiscount $type;
}
