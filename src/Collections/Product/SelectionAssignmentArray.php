<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Product\SelectionAssignment> */
final class SelectionAssignmentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SelectionAssignment::class;
}
