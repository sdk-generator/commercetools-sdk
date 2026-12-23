<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AssociateRoleAssignmentInheritance;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleAssignment extends DTO
{
    #[Required]
    public AssociateRoleKeyReference $associateRole;

    #[Required]
    public AssociateRoleAssignmentInheritance $inheritance;
}
