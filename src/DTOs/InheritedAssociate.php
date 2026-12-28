<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\InheritedAssociateRoleAssignmentArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InheritedAssociate extends DTO
{
    #[Required]
    public InheritedAssociateRoleAssignmentArray $associateRoleAssignments;

    #[Required]
    public CustomerReference $customer;
}
