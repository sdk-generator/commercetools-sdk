<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\DiscountedLineItemPriceForQuantity;
use \TypedArray\TypedCollection;

final class OrderCustomLineItemDiscountSetMessageDiscountedPricePerQuantity extends TypedCollection
{
    protected DiscountedLineItemPriceForQuantity $type;
}
