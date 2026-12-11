<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Location> */
final class LocationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Location::class;
}
