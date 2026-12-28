<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalRuleCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ApprovalRule $approvalRule;
}
