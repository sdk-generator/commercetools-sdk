<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Discount;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Discount\Code> */
final class CodeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discount\Code::class;
}
