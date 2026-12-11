<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Price;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Price\Tier> */
final class TierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Price\Tier::class;
}
