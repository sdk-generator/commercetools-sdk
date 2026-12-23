<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChannelAddRolesActionRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChannelAddRolesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ChannelAddRolesActionRoles $roles;
}
