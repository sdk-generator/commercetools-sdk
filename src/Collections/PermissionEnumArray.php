<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\Enums\PermissionEnum> */
final class PermissionEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\PermissionEnum::class;
}
