<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductPriceDiscountsSetUpdatedPrice;
use \TypedArray\TypedCollection;

final class ProductPriceDiscountsSetMessagePayloadUpdatedPrices extends TypedCollection
{
    protected ProductPriceDiscountsSetUpdatedPrice $type;
}
