<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DeliveryItemArray;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Parcel extends DTO
{
    #[Required]
    public string $createdAt;

    public CustomFields $custom;

    #[Required]
    public string $id;

    public DeliveryItemArray $items;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    public ParcelMeasurements $measurements;

    public TrackingData $trackingData;
}
