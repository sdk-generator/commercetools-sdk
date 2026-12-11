<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Transaction;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Transaction\Draft> */
final class DraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Transaction\Draft::class;
}
