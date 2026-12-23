<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\SearchSorting;
use \TypedArray\TypedCollection;

final class CustomerSearchRequestSort extends TypedCollection
{
    protected SearchSorting $type;
}
