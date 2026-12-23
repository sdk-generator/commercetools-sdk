<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\OrderSearchSorting;
use \TypedArray\TypedCollection;

final class OrderSearchRequestSort extends TypedCollection
{
    protected OrderSearchSorting $type;
}
