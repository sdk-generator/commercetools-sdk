<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodInfoMethodSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $method;

    public string $oldMethod;
}
