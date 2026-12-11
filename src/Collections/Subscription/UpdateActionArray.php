<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Subscription;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Subscription\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Subscription\UpdateAction::class;
}
