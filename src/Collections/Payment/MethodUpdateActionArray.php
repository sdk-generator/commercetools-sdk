<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Payment\MethodUpdateAction> */
final class MethodUpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\MethodUpdateAction::class;
}
