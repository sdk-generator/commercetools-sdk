<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StateAddRolesActionRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateAddRolesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public StateAddRolesActionRoles $roles;
}
