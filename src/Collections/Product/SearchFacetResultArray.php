<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Product\SearchFacetResult> */
final class SearchFacetResultArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SearchFacetResult::class;
}
