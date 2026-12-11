<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\stdClass> */
final class AndArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \stdClass::class;
}
