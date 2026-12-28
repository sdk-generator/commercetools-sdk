<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateRoleAssignmentDraftArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MyBusinessUnitAssociateDraft extends DTO
{
    #[Required, Length(min: 1)]
    public AssociateRoleAssignmentDraftArray $associateRoleAssignments;

    #[Required]
    public MyCustomerDraft $customer;

    #[Required]
    public int $version;
}
