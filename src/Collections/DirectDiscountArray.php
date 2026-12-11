<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\DirectDiscount> */
final class DirectDiscountArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\DirectDiscount::class;
}
