<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Cart\DiscountResourceIdentifier> */
final class DiscountResourceIdentifierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Cart\DiscountResourceIdentifier::class;
}
