<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderShippingInfoSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ShippingInfo $oldShippingInfo;

    public ShippingInfo $shippingInfo;
}
