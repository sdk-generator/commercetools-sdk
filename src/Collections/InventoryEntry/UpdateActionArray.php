<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\InventoryEntry;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\InventoryEntry\UpdateAction::class;
}
