<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Search;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Search\Keyword> */
final class KeywordArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Search\Keyword::class;
}
