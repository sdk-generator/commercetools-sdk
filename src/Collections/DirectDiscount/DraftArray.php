<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\DirectDiscount;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\DirectDiscount\Draft> */
final class DraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\DirectDiscount\Draft::class;
}
