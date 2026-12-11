<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Variant\Projection> */
final class ProjectionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\Projection::class;
}
