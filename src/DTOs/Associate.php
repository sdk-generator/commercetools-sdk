<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRoleAssignmentArray;
use \CommercetoolsSDK\Collections\Associate\Roles;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Associate extends DTO
{
    #[Required, Length(max: 5)]
    public AssociateRoleAssignmentArray $associateRoleAssignments;

    #[Required]
    public CustomerReference $customer;

    public Roles $roles;
}
