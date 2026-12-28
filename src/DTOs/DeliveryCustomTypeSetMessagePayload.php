<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryCustomTypeSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomFields $customFields;

    #[Required]
    public string $deliveryId;

    public string $previousTypeId;
}
