<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\{
    ApprovalFlowApproveAction, ApprovalFlowRejectAction, ApprovalFlowSetCustomFieldAction,
    ApprovalFlowSetCustomTypeAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class ApprovalFlowUpdateActions extends TypedCollection
{
    #[Discriminator('action', ['approve' => ApprovalFlowApproveAction::class, 'reject' => ApprovalFlowRejectAction::class, 'setCustomField' => ApprovalFlowSetCustomFieldAction::class, 'setCustomType' => ApprovalFlowSetCustomTypeAction::class])]
    protected ApprovalFlowRejectAction|ApprovalFlowSetCustomFieldAction|ApprovalFlowSetCustomTypeAction|ApprovalFlowApproveAction $type;
}
