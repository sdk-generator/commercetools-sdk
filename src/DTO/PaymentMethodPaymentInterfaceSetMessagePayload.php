<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodPaymentInterfaceSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $oldPaymentInterface;

    public string $paymentInterface;
}
