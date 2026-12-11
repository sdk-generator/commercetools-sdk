<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Channel;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Channel\ResourceIdentifier> */
final class ResourceIdentifierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Channel\ResourceIdentifier::class;
}
