<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\LineItem;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\LineItem\Draft> */
final class DraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\LineItem\Draft::class;
}
