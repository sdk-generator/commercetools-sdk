<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Product;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Product\SelectionSetting> */
final class SelectionSettingArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Product\SelectionSetting::class;
}
