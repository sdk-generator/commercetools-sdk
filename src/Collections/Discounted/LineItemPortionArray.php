<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Discounted;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Discounted\LineItemPortion> */
final class LineItemPortionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discounted\LineItemPortion::class;
}
