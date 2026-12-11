<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\Enums\TypeIdEnum> */
final class TypeIdEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\TypeIdEnum::class;
}
