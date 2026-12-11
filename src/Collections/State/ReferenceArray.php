<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\State;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\State\Reference> */
final class ReferenceArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\State\Reference::class;
}
