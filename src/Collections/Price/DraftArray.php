<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Price;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Price\Draft> */
final class DraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Price\Draft::class;
}
