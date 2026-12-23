<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductSelectionAssignment;
use \TypedArray\TypedCollection;

final class ProductsInStorePagedQueryResponseResults extends TypedCollection
{
    protected ProductSelectionAssignment $type;
}
