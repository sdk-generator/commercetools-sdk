<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ApprovalRuleStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitConfiguration extends DTO
{
    public AssociateRoleKeyReference $myBusinessUnitAssociateRoleOnCreation;

    #[Required]
    public ApprovalRuleStatus $myBusinessUnitStatusOnCreation;
}
