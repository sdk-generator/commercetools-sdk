<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Custom;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Custom\LineItem> */
final class LineItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Custom\LineItem::class;
}
