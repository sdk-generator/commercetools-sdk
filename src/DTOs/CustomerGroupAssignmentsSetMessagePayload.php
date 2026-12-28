<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CustomerGroupAssignmentArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerGroupAssignmentsSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomerGroupAssignmentArray $customerGroupAssignments;

    #[Required]
    public CustomerGroupAssignmentArray $oldCustomerGroupAssignments;
}
