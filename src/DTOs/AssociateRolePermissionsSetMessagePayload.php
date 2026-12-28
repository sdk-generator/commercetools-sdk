<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRolePermissionsSetMessagePayload\Permissions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRolePermissionsSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Permissions $permissions;
}
