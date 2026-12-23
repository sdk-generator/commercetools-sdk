<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssociateDraftAssociateRoleAssignments, AssociateDraftRoles};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class AssociateDraft extends DTO
{
    #[Required, Items(min: 1, max: 5)]
    public AssociateDraftAssociateRoleAssignments $associateRoleAssignments;

    #[Required]
    public CustomerResourceIdentifier $customer;

    public AssociateDraftRoles $roles;
}
