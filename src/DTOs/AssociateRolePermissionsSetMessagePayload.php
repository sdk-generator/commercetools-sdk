<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRolePermissionsSetMessagePayloadPermissions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRolePermissionsSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public AssociateRolePermissionsSetMessagePayloadPermissions $permissions;
}
