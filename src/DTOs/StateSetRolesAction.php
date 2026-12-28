<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StateSetRolesAction\Roles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StateSetRolesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public Roles $roles;
}
