<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Store;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Store\ResourceIdentifier> */
final class ResourceIdentifierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Store\ResourceIdentifier::class;
}
