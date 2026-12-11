<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurringOrder;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\RecurringOrder\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurringOrder\UpdateAction::class;
}
