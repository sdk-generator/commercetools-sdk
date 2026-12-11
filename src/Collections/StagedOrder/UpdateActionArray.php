<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StagedOrder;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\StagedOrder\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction::class;
}
