<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Custom\FieldEnumValue> */
final class FieldEnumValueArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\FieldEnumValue::class;
}
