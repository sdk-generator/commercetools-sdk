<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ShoppingList;
use \TypedArray\TypedCollection;

final class ShoppingListPagedQueryResponseResults extends TypedCollection
{
    protected ShoppingList $type;
}
