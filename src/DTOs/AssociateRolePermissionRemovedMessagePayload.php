<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\Permission;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRolePermissionRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Permission $permission;
}
