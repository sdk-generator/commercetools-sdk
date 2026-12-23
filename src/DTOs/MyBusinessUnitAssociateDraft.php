<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\MyBusinessUnitAssociateDraftAssociateRoleAssignments;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MyBusinessUnitAssociateDraft extends DTO
{
    #[Required, Items(min: 1)]
    public MyBusinessUnitAssociateDraftAssociateRoleAssignments $associateRoleAssignments;

    #[Required]
    public MyCustomerDraft $customer;

    #[Required]
    public int $version;
}
