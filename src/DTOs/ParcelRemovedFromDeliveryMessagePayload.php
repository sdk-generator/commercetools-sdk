<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ParcelRemovedFromDeliveryMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $deliveryId;

    #[Required]
    public Parcel $parcel;

    public string $shippingKey;
}
