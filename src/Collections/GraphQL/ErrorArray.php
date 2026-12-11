<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\GraphQL;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\GraphQL\Error> */
final class ErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\GraphQL\Error::class;
}
