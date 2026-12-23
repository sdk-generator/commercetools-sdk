<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CentPrecisionMoney;
use \TypedArray\TypedCollection;

final class CartDiscountValueAbsoluteMoney extends TypedCollection
{
    protected CentPrecisionMoney $type;
}
