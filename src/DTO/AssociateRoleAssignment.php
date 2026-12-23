<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\AssociateRoleInheritanceMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleAssignment extends DTO
{
    #[Required]
    public AssociateRoleKeyReference $associateRole;

    #[Required]
    public AssociateRoleInheritanceMode $inheritance;
}
