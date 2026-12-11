<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Search;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Search\Sorting> */
final class SortingArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Search\Sorting::class;
}
