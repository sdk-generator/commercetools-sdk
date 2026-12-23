<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Order;
use \TypedArray\TypedCollection;

final class OrderPagedQueryResponseResults extends TypedCollection
{
    protected Order $type;
}
