<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Channel;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Channel\UpdateAction> */
final class UpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Channel\UpdateAction::class;
}
