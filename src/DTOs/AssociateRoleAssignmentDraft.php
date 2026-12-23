<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\AssociateRoleAssignmentDraftInheritance;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleAssignmentDraft extends DTO
{
    #[Required]
    public AssociateRoleResourceIdentifier $associateRole;

    public AssociateRoleAssignmentDraftInheritance $inheritance;
}
