<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingList;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\ShoppingList\LineItem> */
final class LineItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShoppingList\LineItem::class;
}
