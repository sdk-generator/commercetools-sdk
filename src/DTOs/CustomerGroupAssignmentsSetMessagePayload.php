<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CustomerGroupAssignmentsSetMessagePayloadCustomerGroupAssignments,
    CustomerGroupAssignmentsSetMessagePayloadOldCustomerGroupAssignments
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerGroupAssignmentsSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomerGroupAssignmentsSetMessagePayloadCustomerGroupAssignments $customerGroupAssignments;

    #[Required]
    public CustomerGroupAssignmentsSetMessagePayloadOldCustomerGroupAssignments $oldCustomerGroupAssignments;
}
