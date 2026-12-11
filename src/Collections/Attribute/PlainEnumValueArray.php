<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Attribute\PlainEnumValue> */
final class PlainEnumValueArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\PlainEnumValue::class;
}
