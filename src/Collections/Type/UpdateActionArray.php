<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Type;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Type\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Type\UpdateAction::class;
}
