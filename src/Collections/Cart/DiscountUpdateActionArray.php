<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Cart;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction> */
final class DiscountUpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Cart\DiscountUpdateAction::class;
}
