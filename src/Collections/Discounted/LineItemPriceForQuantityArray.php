<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Discounted;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity> */
final class LineItemPriceForQuantityArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity::class;
}
