<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\Permission;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRolePermissionAddedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Permission $permission;
}
