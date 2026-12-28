<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ShippingMethod;
use \TypedArray\TypedCollection;

final class ShippingMethodArray extends TypedCollection
{
    protected ShippingMethod $type;
}
