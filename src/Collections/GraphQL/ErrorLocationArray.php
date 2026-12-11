<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\GraphQL;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\GraphQL\ErrorLocation> */
final class ErrorLocationArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\GraphQL\ErrorLocation::class;
}
