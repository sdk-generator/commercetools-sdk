<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CartDiscountReference;
use \TypedArray\TypedCollection;

final class DiscountCodeCartDiscounts extends TypedCollection
{
    protected CartDiscountReference $type;
}
