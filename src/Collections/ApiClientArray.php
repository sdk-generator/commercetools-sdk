<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\ApiClient> */
final class ApiClientArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\ApiClient::class;
}
