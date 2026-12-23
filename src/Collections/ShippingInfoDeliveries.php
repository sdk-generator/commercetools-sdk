<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Delivery;
use \TypedArray\TypedCollection;

final class ShippingInfoDeliveries extends TypedCollection
{
    protected Delivery $type;
}
