<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRoleAssignmentDraftArray;
use \CommercetoolsSDK\Collections\AssociateDraft\Roles;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AssociateDraft extends DTO
{
    #[Required, Length(min: 1, max: 5)]
    public AssociateRoleAssignmentDraftArray $associateRoleAssignments;

    #[Required]
    public CustomerResourceIdentifier $customer;

    public Roles $roles;
}
