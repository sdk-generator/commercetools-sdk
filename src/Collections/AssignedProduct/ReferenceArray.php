<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssignedProduct;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\AssignedProduct\Reference> */
final class ReferenceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\AssignedProduct\Reference::class;
}
