<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Channel;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Channel\Reference> */
final class ReferenceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Channel\Reference::class;
}
