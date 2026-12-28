<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ShoppingListLineItem;
use \TypedArray\TypedCollection;

final class ShoppingListLineItemArray extends TypedCollection
{
    protected ShoppingListLineItem $type;
}
