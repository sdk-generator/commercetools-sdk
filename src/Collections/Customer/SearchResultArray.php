<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Customer;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Customer\SearchResult> */
final class SearchResultArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Customer\SearchResult::class;
}
