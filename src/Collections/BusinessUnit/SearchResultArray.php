<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\BusinessUnit\SearchResult> */
final class SearchResultArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\BusinessUnit\SearchResult::class;
}
