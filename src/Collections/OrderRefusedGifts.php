<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CartDiscountReference;
use \TypedArray\TypedCollection;

final class OrderRefusedGifts extends TypedCollection
{
    protected CartDiscountReference $type;
}
