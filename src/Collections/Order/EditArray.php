<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Order;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Order\Edit> */
final class EditArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Order\Edit::class;
}
