<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\CartDiscountReference;
use \TypedArray\TypedCollection;

final class DiscountCodeCartDiscounts extends TypedCollection
{
    protected CartDiscountReference $type;
}
