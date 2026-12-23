<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\AssociateRoleInheritanceMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleAssignmentDraft extends DTO
{
    #[Required]
    public AssociateRoleResourceIdentifier $associateRole;

    public AssociateRoleInheritanceMode $inheritance;
}
