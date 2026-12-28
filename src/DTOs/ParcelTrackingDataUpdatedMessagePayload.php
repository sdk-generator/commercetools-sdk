<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ParcelTrackingDataUpdatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $deliveryId;

    #[Required]
    public string $parcelId;

    public string $shippingKey;

    public TrackingData $trackingData;
}
