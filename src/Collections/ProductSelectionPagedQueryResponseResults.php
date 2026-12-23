<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductSelection;
use \TypedArray\TypedCollection;

final class ProductSelectionPagedQueryResponseResults extends TypedCollection
{
    protected ProductSelection $type;
}
