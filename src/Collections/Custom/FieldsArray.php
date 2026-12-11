<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Custom\Fields> */
final class FieldsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\Fields::class;
}
