<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\CustomLineItem;
use \TypedArray\TypedCollection;

final class OrderCustomLineItems extends TypedCollection
{
    protected CustomLineItem $type;
}
