<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Discount;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Discount\CodeInfo> */
final class CodeInfoArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discount\CodeInfo::class;
}
