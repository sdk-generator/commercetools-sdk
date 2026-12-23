<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssociateAssociateRoleAssignments, AssociateRoles};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Associate extends DTO
{
    #[Required, Items(max: 5)]
    public AssociateAssociateRoleAssignments $associateRoleAssignments;

    #[Required]
    public CustomerReference $customer;

    public AssociateRoles $roles;
}
