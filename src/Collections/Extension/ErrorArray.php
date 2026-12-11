<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Extension\Error> */
final class ErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\Error::class;
}
