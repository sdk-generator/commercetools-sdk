<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\Enums\DeprecatedEnum> */
final class DeprecatedEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\DeprecatedEnum::class;
}
