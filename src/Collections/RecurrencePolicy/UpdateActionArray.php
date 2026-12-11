<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\RecurrencePolicy;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\RecurrencePolicy\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\RecurrencePolicy\UpdateAction::class;
}
