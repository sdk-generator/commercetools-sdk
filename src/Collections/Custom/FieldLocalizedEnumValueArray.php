<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Custom\FieldLocalizedEnumValue> */
final class FieldLocalizedEnumValueArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\FieldLocalizedEnumValue::class;
}
