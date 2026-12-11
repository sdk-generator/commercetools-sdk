<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Payment\AllocationDraft> */
final class AllocationDraftArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Payment\AllocationDraft::class;
}
