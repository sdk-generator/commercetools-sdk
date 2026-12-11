<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Category;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Category\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Category\UpdateAction::class;
}
