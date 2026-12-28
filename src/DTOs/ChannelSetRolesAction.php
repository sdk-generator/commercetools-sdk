<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChannelSetRolesAction\Roles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChannelSetRolesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public Roles $roles;
}
