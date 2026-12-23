<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Price;
use \TypedArray\TypedCollection;

final class ProductPricesSetMessagePayloadPrices extends TypedCollection
{
    protected Price $type;
}
