<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Attribute\Reference> */
final class ReferenceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\Reference::class;
}
