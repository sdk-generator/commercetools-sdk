<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRoleUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleUpdate extends DTO
{
    #[Required]
    public AssociateRoleUpdateActions $actions;

    #[Required]
    public int $version;
}
