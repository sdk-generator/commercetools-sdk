<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Order\SearchSorting> */
final class SearchSortingArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Order\SearchSorting::class;
}
