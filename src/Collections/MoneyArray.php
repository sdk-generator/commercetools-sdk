<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Money;
use \TypedArray\TypedCollection;

final class MoneyArray extends TypedCollection
{
    protected Money $type;
}
