<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\Inheritance;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AssociateRoleAssignment extends DTO
{
    #[Required]
    public AssociateRoleKeyReference $associateRole;

    #[Required]
    public Inheritance $inheritance;
}
