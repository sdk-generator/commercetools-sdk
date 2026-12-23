<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\DirectDiscountDraft;
use \TypedArray\TypedCollection;

final class StagedOrderSetDirectDiscountsActionDiscounts extends TypedCollection
{
    protected DirectDiscountDraft $type;
}
