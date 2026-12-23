<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecurringOrderNowRequestedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $reason;

    #[Required]
    public string $requestedAt;
}
