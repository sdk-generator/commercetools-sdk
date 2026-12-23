<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\MethodTaxedPrice;
use \TypedArray\TypedCollection;

final class OrderLineItemDiscountSetMessagePayloadTaxedPricePortions extends TypedCollection
{
    protected MethodTaxedPrice $type;
}
