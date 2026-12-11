<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Extension\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\UpdateAction::class;
}
