<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\SearchSorting;
use \TypedArray\TypedCollection;

final class CustomerSearchRequestSort extends TypedCollection
{
    protected SearchSorting $type;
}
