<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentStatusInterfaceCodeSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $interfaceCode;

    #[Required]
    public string $paymentId;
}
