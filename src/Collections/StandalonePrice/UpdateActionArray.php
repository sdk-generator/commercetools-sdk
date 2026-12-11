<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StandalonePrice;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\StandalonePrice\UpdateAction::class;
}
