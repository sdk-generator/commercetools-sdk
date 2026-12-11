<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Asset;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Asset\Draft> */
final class DraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Asset\Draft::class;
}
