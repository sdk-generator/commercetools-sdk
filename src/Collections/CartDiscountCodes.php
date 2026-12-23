<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DiscountCodeInfo;
use \TypedArray\TypedCollection;

final class CartDiscountCodes extends TypedCollection
{
    protected DiscountCodeInfo $type;
}
