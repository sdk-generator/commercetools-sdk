<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InheritedAssociateRoleAssignment extends DTO
{
    #[Required]
    public AssociateRoleKeyReference $associateRole;

    #[Required]
    public BusinessUnitKeyReference $source;
}
