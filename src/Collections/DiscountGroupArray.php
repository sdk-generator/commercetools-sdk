<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\DiscountGroup;
use \TypedArray\TypedCollection;

final class DiscountGroupArray extends TypedCollection
{
    protected DiscountGroup $type;
}
