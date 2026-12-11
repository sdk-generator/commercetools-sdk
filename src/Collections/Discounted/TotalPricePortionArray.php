<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Discounted;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Discounted\TotalPricePortion> */
final class TotalPricePortionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discounted\TotalPricePortion::class;
}
