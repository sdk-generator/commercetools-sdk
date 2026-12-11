<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Cart\DiscountReference> */
final class DiscountReferenceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Cart\DiscountReference::class;
}
