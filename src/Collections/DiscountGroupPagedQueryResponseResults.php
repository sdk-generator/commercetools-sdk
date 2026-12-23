<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DiscountGroup;
use \TypedArray\TypedCollection;

final class DiscountGroupPagedQueryResponseResults extends TypedCollection
{
    protected DiscountGroup $type;
}
