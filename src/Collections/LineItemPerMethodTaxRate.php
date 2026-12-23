<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\MethodTaxRate;
use \TypedArray\TypedCollection;

final class LineItemPerMethodTaxRate extends TypedCollection
{
    protected MethodTaxRate $type;
}
