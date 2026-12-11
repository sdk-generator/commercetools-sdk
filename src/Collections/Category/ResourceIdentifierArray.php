<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Category;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Category\ResourceIdentifier> */
final class ResourceIdentifierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Category\ResourceIdentifier::class;
}
