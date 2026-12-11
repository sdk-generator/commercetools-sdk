<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Variant\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\UpdateAction::class;
}
