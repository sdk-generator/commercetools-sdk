<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Product\Projection> */
final class ProjectionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\Projection::class;
}
