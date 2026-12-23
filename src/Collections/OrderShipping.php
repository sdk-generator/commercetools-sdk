<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Shipping;
use \TypedArray\TypedCollection;

final class OrderShipping extends TypedCollection
{
    protected Shipping $type;
}
