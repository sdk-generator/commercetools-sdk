<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\OrderEditUpdate;

use \CommercetoolsSDK\DTOs\{
    OrderEditAddStagedActionAction, OrderEditSetCommentAction, OrderEditSetCustomFieldAction,
    OrderEditSetCustomTypeAction, OrderEditSetKeyAction, OrderEditSetStagedActionsAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addStagedAction' => OrderEditAddStagedActionAction::class, 'setComment' => OrderEditSetCommentAction::class, 'setCustomField' => OrderEditSetCustomFieldAction::class, 'setCustomType' => OrderEditSetCustomTypeAction::class, 'setKey' => OrderEditSetKeyAction::class, 'setStagedActions' => OrderEditSetStagedActionsAction::class])]
    protected OrderEditAddStagedActionAction|OrderEditSetCommentAction|OrderEditSetCustomFieldAction|OrderEditSetCustomTypeAction|OrderEditSetKeyAction|OrderEditSetStagedActionsAction $type;
}
