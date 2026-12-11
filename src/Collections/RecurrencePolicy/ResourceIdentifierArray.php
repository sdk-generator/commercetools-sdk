<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurrencePolicy;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier> */
final class ResourceIdentifierArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurrencePolicy\ResourceIdentifier::class;
}
