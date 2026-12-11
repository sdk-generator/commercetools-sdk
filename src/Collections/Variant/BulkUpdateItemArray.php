<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Variant;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Variant\BulkUpdateItem> */
final class BulkUpdateItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Variant\BulkUpdateItem::class;
}
