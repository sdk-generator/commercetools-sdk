<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\CustomerSetCustomerGroupAssignmentsActionCustomerGroupAssignments;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerSetCustomerGroupAssignmentsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CustomerSetCustomerGroupAssignmentsActionCustomerGroupAssignments $customerGroupAssignments;
}
