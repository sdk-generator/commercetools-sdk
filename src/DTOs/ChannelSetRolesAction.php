<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChannelSetRolesActionRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChannelSetRolesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ChannelSetRolesActionRoles $roles;
}
