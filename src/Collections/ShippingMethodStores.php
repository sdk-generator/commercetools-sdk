<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StoreKeyReference;
use \TypedArray\TypedCollection;

final class ShippingMethodStores extends TypedCollection
{
    protected StoreKeyReference $type;
}
