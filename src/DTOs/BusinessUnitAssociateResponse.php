<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    BusinessUnitAssociateResponseAssociateRoles, BusinessUnitAssociateResponseInheritedAssociateRoles,
    BusinessUnitAssociateResponsePermissions
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitAssociateResponse extends DTO
{
    #[Required]
    public BusinessUnitAssociateResponseAssociateRoles $associateRoles;

    #[Required]
    public CustomerReference $customer;

    #[Required]
    public BusinessUnitAssociateResponseInheritedAssociateRoles $inheritedAssociateRoles;

    #[Required]
    public BusinessUnitAssociateResponsePermissions $permissions;
}
