<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Extension\ResourceIdentifier> */
final class ResourceIdentifierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\ResourceIdentifier::class;
}
