<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Discount;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Discount\Group> */
final class GroupArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Discount\Group::class;
}
