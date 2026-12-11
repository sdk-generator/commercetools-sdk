<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingList;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\ShoppingList\LineItemDraft> */
final class LineItemDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ShoppingList\LineItemDraft::class;
}
