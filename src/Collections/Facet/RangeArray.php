<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Facet;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Facet\Range> */
final class RangeArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Facet\Range::class;
}
