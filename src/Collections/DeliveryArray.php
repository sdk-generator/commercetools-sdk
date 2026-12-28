<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Delivery;
use \TypedArray\TypedCollection;

final class DeliveryArray extends TypedCollection
{
    protected Delivery $type;
}
