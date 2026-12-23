<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\DirectDiscount;
use \TypedArray\TypedCollection;

final class QuoteDirectDiscounts extends TypedCollection
{
    protected DirectDiscount $type;
}
