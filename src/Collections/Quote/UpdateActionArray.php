<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Quote;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Quote\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Quote\UpdateAction::class;
}
