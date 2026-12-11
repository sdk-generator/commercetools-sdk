<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Approval\Flow> */
final class FlowArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Approval\Flow::class;
}
