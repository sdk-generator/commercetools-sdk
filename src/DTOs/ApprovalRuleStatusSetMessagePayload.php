<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ApprovalRuleStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalRuleStatusSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ApprovalRuleStatus $oldStatus;

    #[Required]
    public ApprovalRuleStatus $status;
}
