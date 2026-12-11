<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approver;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Approver\Disjunction> */
final class DisjunctionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Approver\Disjunction::class;
}
