<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Extension;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Extension\Trigger> */
final class TriggerArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Extension\Trigger::class;
}
