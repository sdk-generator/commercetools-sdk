<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CustomerGroupAssignmentArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitCustomerGroupAssignmentsSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public CustomerGroupAssignmentArray $customerGroupAssignments;

    public CustomerGroupAssignmentArray $oldCustomerGroupAssignments;
}
