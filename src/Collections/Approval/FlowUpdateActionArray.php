<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Collections\Approval;

/** @extends \TypedArray\TypedArray<\CommercetoolsSDK\DTOs\Approval\FlowUpdateAction> */
final class FlowUpdateActionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CommercetoolsSDK\DTOs\Approval\FlowUpdateAction::class;
}
