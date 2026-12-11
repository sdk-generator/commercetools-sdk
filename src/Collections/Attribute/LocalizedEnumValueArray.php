<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue> */
final class LocalizedEnumValueArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue::class;
}
