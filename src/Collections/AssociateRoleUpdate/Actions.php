<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AssociateRoleUpdate;

use \CommercetoolsSDK\DTOs\{
    AssociateRoleAddPermissionAction, AssociateRoleChangeBuyerAssignableAction, AssociateRoleRemovePermissionAction,
    AssociateRoleSetCustomFieldAction, AssociateRoleSetCustomTypeAction, AssociateRoleSetNameAction,
    AssociateRoleSetPermissionsAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addPermission' => AssociateRoleAddPermissionAction::class, 'changeBuyerAssignable' => AssociateRoleChangeBuyerAssignableAction::class, 'removePermission' => AssociateRoleRemovePermissionAction::class, 'setCustomField' => AssociateRoleSetCustomFieldAction::class, 'setCustomType' => AssociateRoleSetCustomTypeAction::class, 'setName' => AssociateRoleSetNameAction::class, 'setPermissions' => AssociateRoleSetPermissionsAction::class])]
    protected AssociateRoleAddPermissionAction|AssociateRoleChangeBuyerAssignableAction|AssociateRoleRemovePermissionAction|AssociateRoleSetCustomFieldAction|AssociateRoleSetCustomTypeAction|AssociateRoleSetNameAction|AssociateRoleSetPermissionsAction $type;
}
