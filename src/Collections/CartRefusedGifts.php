<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CartDiscountReference;
use \TypedArray\TypedCollection;

final class CartRefusedGifts extends TypedCollection
{
    protected CartDiscountReference $type;
}
