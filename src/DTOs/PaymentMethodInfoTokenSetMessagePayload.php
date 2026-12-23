<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodInfoTokenSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public PaymentMethodToken $oldToken;

    public PaymentMethodToken $token;
}
