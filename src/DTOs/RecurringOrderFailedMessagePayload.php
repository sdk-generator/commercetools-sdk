<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RecurringOrderFailedMessagePayloadErrors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecurringOrderFailedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $cartId;

    public RecurringOrderFailedMessagePayloadErrors $errors;

    #[Required]
    public string $failedAt;

    #[Required]
    public string $failureReason;

    #[Required]
    public string $orderScheduledAt;
}
