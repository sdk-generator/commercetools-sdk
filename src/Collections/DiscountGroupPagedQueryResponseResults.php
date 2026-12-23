<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\DiscountGroup;
use \TypedArray\TypedCollection;

final class DiscountGroupPagedQueryResponseResults extends TypedCollection
{
    protected DiscountGroup $type;
}
