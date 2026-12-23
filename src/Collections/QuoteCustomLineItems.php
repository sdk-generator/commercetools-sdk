<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomLineItem;
use \TypedArray\TypedCollection;

final class QuoteCustomLineItems extends TypedCollection
{
    protected CustomLineItem $type;
}
