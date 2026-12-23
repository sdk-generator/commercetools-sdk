<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ShoppingListLineItemDraft;
use \TypedArray\TypedCollection;

final class MyShoppingListDraftLineItems extends TypedCollection
{
    protected ShoppingListLineItemDraft $type;
}
