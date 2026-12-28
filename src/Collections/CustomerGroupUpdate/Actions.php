<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\CustomerGroupUpdate;

use \CommercetoolsSDK\DTOs\{
    CustomerGroupChangeNameAction, CustomerGroupSetCustomFieldAction, CustomerGroupSetCustomTypeAction,
    CustomerGroupSetKeyAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeName' => CustomerGroupChangeNameAction::class, 'setCustomField' => CustomerGroupSetCustomFieldAction::class, 'setCustomType' => CustomerGroupSetCustomTypeAction::class, 'setKey' => CustomerGroupSetKeyAction::class])]
    protected CustomerGroupChangeNameAction|CustomerGroupSetCustomFieldAction|CustomerGroupSetCustomTypeAction|CustomerGroupSetKeyAction $type;
}
