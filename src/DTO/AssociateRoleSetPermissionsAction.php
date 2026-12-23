<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\AssociateRoleSetPermissionsActionPermissions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleSetPermissionsAction extends DTO
{
    #[Required]
    public string $action;

    public AssociateRoleSetPermissionsActionPermissions $permissions;
}
