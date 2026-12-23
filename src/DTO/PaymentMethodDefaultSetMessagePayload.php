<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodDefaultSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public bool $default;

    #[Required]
    public bool $oldDefault;
}
