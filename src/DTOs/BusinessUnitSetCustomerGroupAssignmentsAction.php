<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\BusinessUnitSetCustomerGroupAssignmentsActionCustomerGroupAssignments;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitSetCustomerGroupAssignmentsAction extends DTO
{
    #[Required]
    public string $action;

    public BusinessUnitSetCustomerGroupAssignmentsActionCustomerGroupAssignments $customerGroupAssignments;
}
