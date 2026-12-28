<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Order;
use \TypedArray\TypedCollection;

final class OrderArray extends TypedCollection
{
    protected Order $type;
}
