<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\State;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\State\ResourceIdentifier> */
final class ResourceIdentifierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\State\ResourceIdentifier::class;
}
