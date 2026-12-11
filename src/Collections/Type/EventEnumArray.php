<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Type;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\Enums\Type\EventEnum> */
final class EventEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\Enums\Type\EventEnum::class;
}
