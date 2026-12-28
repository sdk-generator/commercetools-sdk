<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StateUpdate;

use \CommercetoolsSDK\DTOs\{
    StateAddRolesAction, StateChangeInitialAction, StateChangeKeyAction, StateChangeTypeAction, StateRemoveRolesAction,
    StateSetDescriptionAction, StateSetNameAction, StateSetRolesAction, StateSetTransitionsAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addRoles' => StateAddRolesAction::class, 'changeInitial' => StateChangeInitialAction::class, 'changeKey' => StateChangeKeyAction::class, 'changeType' => StateChangeTypeAction::class, 'removeRoles' => StateRemoveRolesAction::class, 'setDescription' => StateSetDescriptionAction::class, 'setName' => StateSetNameAction::class, 'setRoles' => StateSetRolesAction::class, 'setTransitions' => StateSetTransitionsAction::class])]
    protected StateAddRolesAction|StateChangeInitialAction|StateChangeKeyAction|StateChangeTypeAction|StateRemoveRolesAction|StateSetDescriptionAction|StateSetNameAction|StateSetRolesAction|StateSetTransitionsAction $type;
}
