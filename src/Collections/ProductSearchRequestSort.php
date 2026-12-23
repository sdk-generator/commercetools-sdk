<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\SearchSorting;
use \TypedArray\TypedCollection;

final class ProductSearchRequestSort extends TypedCollection
{
    protected SearchSorting $type;
}
