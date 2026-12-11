<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Product\SearchFacetResultBucketEntry> */
final class SearchFacetResultBucketEntryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SearchFacetResultBucketEntry::class;
}
