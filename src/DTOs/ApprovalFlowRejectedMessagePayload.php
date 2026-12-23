<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalFlowRejectedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomerReference $associate;

    #[Required]
    public OrderReference $order;

    public string $rejectionReason;
}
