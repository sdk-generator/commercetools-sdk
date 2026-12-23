<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DiscountedTotalPricePortion;
use \TypedArray\TypedCollection;

final class DiscountOnTotalPriceIncludedDiscounts extends TypedCollection
{
    protected DiscountedTotalPricePortion $type;
}
