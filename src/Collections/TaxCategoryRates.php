<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\TaxRate;
use \TypedArray\TypedCollection;

final class TaxCategoryRates extends TypedCollection
{
    protected TaxRate $type;
}
