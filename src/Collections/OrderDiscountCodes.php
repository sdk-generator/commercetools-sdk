<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\DiscountCodeInfo;
use \TypedArray\TypedCollection;

final class OrderDiscountCodes extends TypedCollection
{
    protected DiscountCodeInfo $type;
}
