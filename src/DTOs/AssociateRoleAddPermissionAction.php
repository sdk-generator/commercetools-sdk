<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\Permission;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleAddPermissionAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public Permission $permission;
}
