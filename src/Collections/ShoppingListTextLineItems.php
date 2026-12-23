<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\TextLineItem;
use \TypedArray\TypedCollection;

final class ShoppingListTextLineItems extends TypedCollection
{
    protected TextLineItem $type;
}
