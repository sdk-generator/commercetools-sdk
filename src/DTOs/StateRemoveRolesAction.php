<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StateRemoveRolesActionRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateRemoveRolesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public StateRemoveRolesActionRoles $roles;
}
