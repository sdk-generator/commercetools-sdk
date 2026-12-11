<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Delivery;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Delivery\Item> */
final class ItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Delivery\Item::class;
}
