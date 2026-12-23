<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomLineItem;
use \TypedArray\TypedCollection;

final class OrderCustomLineItems extends TypedCollection
{
    protected CustomLineItem $type;
}
