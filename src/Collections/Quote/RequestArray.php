<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Quote;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Quote\Request> */
final class RequestArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Quote\Request::class;
}
