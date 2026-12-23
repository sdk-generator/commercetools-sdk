<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CartDiscountResourceIdentifier;
use \TypedArray\TypedCollection;

final class DiscountCodeChangeCartDiscountsActionCartDiscounts extends TypedCollection
{
    protected CartDiscountResourceIdentifier $type;
}
