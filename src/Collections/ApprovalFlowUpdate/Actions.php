<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ApprovalFlowUpdate;

use \CommercetoolsSDK\DTOs\{
    ApprovalFlowRejectAction, ApprovalFlowSetCustomFieldAction, ApprovalFlowSetCustomTypeAction
};
use \CommercetoolsSDK\DTOs\ApprovalFlowUpdateAction\Option4;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['approve' => Option4::class, 'reject' => ApprovalFlowRejectAction::class, 'setCustomField' => ApprovalFlowSetCustomFieldAction::class, 'setCustomType' => ApprovalFlowSetCustomTypeAction::class])]
    protected ApprovalFlowRejectAction|ApprovalFlowSetCustomFieldAction|ApprovalFlowSetCustomTypeAction|Option4 $type;
}
