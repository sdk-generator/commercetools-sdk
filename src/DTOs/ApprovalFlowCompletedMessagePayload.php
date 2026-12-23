<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ApprovalFlowStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalFlowCompletedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public OrderReference $order;

    #[Required]
    public ApprovalFlowStatus $status;
}
