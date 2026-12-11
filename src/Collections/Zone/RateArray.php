<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Zone;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Zone\Rate> */
final class RateArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Zone\Rate::class;
}
