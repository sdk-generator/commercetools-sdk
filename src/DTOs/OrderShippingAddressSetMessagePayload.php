<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderShippingAddressSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public Address $address;

    public Address $oldAddress;
}
