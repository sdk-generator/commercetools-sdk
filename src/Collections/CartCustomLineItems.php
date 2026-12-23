<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomLineItem;
use \TypedArray\TypedCollection;

final class CartCustomLineItems extends TypedCollection
{
    protected CustomLineItem $type;
}
