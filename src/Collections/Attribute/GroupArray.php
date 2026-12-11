<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Attribute;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Attribute\Group> */
final class GroupArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Attribute\Group::class;
}
