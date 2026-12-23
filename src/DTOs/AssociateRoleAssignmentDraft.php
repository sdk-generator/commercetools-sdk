<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\Inheritance;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleAssignmentDraft extends DTO
{
    #[Required]
    public AssociateRoleResourceIdentifier $associateRole;

    public Inheritance $inheritance;
}
