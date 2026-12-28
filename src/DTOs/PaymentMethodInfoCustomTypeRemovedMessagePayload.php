<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentMethodInfoCustomTypeRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $oldTypeId;
}
