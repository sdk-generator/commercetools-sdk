<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Approval\Rule> */
final class RuleArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Approval\Rule::class;
}
