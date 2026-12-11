<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Rule;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Rule\Approver> */
final class ApproverArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Rule\Approver::class;
}
