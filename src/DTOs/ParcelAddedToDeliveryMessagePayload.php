<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ParcelAddedToDeliveryMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Delivery $delivery;

    #[Required]
    public Parcel $parcel;

    public string $shippingKey;
}
