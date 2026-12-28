<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryAddressSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public Address $address;

    #[Required]
    public string $deliveryId;

    public Address $oldAddress;

    public string $shippingKey;
}
