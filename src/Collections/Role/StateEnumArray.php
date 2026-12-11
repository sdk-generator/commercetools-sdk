<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Role;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\Enums\Role\StateEnum> */
final class StateEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Role\StateEnum::class;
}
