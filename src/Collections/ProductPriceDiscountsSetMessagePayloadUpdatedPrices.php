<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductPriceDiscountsSetUpdatedPrice;
use \TypedArray\TypedCollection;

final class ProductPriceDiscountsSetMessagePayloadUpdatedPrices extends TypedCollection
{
    protected ProductPriceDiscountsSetUpdatedPrice $type;
}
