<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\PaymentState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderPaymentStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public PaymentState $oldPaymentState;

    #[Required]
    public PaymentState $paymentState;
}
