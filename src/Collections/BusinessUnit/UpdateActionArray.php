<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\BusinessUnit;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction::class;
}
