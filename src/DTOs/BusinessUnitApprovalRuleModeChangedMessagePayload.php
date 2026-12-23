<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitApprovalRuleMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitApprovalRuleModeChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public BusinessUnitApprovalRuleMode $approvalRuleMode;

    public BusinessUnitApprovalRuleMode $oldApprovalRuleMode;
}
