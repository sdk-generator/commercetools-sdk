<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Payment\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\UpdateAction::class;
}
