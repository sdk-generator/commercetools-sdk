<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalFlowApproval extends DTO
{
    #[Required]
    public string $approvedAt;

    #[Required]
    public Associate $approver;
}
