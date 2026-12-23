<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\SearchSorting;
use \TypedArray\TypedCollection;

final class BusinessUnitSearchRequestSort extends TypedCollection
{
    protected SearchSorting $type;
}
