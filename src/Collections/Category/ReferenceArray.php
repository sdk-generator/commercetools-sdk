<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Category;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Category\Reference> */
final class ReferenceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Category\Reference::class;
}
