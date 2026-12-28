<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSelection;
use \TypedArray\TypedCollection;

final class ProductSelectionArray extends TypedCollection
{
    protected ProductSelection $type;
}
