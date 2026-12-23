<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalFlowRejection extends DTO
{
    public string $reason;

    #[Required]
    public string $rejectedAt;

    #[Required]
    public Associate $rejecter;
}
