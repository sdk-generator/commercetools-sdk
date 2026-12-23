<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChannelRemoveRolesActionRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChannelRemoveRolesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ChannelRemoveRolesActionRoles $roles;
}
