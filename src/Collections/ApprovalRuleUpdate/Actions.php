<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ApprovalRuleUpdate;

use \CommercetoolsSDK\DTOs\{
    ApprovalRuleSetApproversAction, ApprovalRuleSetCustomFieldAction, ApprovalRuleSetCustomTypeAction,
    ApprovalRuleSetDescriptionAction, ApprovalRuleSetKeyAction, ApprovalRuleSetNameAction,
    ApprovalRuleSetPredicateAction, ApprovalRuleSetRequestersAction, ApprovalRuleSetStatusAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['setApprovers' => ApprovalRuleSetApproversAction::class, 'setCustomField' => ApprovalRuleSetCustomFieldAction::class, 'setCustomType' => ApprovalRuleSetCustomTypeAction::class, 'setDescription' => ApprovalRuleSetDescriptionAction::class, 'setKey' => ApprovalRuleSetKeyAction::class, 'setName' => ApprovalRuleSetNameAction::class, 'setPredicate' => ApprovalRuleSetPredicateAction::class, 'setRequesters' => ApprovalRuleSetRequestersAction::class, 'setStatus' => ApprovalRuleSetStatusAction::class])]
    protected ApprovalRuleSetApproversAction|ApprovalRuleSetCustomFieldAction|ApprovalRuleSetCustomTypeAction|ApprovalRuleSetDescriptionAction|ApprovalRuleSetKeyAction|ApprovalRuleSetNameAction|ApprovalRuleSetPredicateAction|ApprovalRuleSetRequestersAction|ApprovalRuleSetStatusAction $type;
}
