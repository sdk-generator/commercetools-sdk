<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\TaxPortion;
use \TypedArray\TypedCollection;

final class TaxedItemPriceTaxPortions extends TypedCollection
{
    protected TaxPortion $type;
}
