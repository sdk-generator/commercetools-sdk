<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Payment\Method> */
final class MethodArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\Method::class;
}
