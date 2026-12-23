<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitApprovalRuleMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitChangeApprovalRuleModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BusinessUnitApprovalRuleMode $approvalRuleMode;
}
