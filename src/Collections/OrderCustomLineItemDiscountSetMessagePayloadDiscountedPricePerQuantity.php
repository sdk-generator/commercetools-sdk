<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DiscountedLineItemPriceForQuantity;
use \TypedArray\TypedCollection;

final class OrderCustomLineItemDiscountSetMessagePayloadDiscountedPricePerQuantity extends TypedCollection
{
    protected DiscountedLineItemPriceForQuantity $type;
}
