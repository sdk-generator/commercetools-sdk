<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ShoppingList;
use \TypedArray\TypedCollection;

final class ShoppingListArray extends TypedCollection
{
    protected ShoppingList $type;
}
