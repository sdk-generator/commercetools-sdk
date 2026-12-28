<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRoleArray;
use \CommercetoolsSDK\Collections\BusinessUnitAssociateResponse\Permissions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitAssociateResponse extends DTO
{
    #[Required]
    public AssociateRoleArray $associateRoles;

    #[Required]
    public CustomerReference $customer;

    #[Required]
    public AssociateRoleArray $inheritedAssociateRoles;

    #[Required]
    public Permissions $permissions;
}
