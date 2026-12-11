<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Role;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\Enums\Role\ChannelEnum> */
final class ChannelEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Role\ChannelEnum::class;
}
