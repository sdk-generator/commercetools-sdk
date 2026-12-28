<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ParcelMeasurementsUpdatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $deliveryId;

    public ParcelMeasurements $measurements;

    #[Required]
    public string $parcelId;

    public string $shippingKey;
}
