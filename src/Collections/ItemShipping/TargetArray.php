<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ItemShipping;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\ItemShipping\Target> */
final class TargetArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ItemShipping\Target::class;
}
