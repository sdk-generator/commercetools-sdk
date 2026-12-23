<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderAddParcelToDeliveryActionItems;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderAddParcelToDeliveryAction extends DTO
{
    #[Required]
    public string $action;

    public CustomFieldsDraft $custom;

    public string $deliveryId;

    public string $deliveryKey;

    public OrderAddParcelToDeliveryActionItems $items;

    public ParcelMeasurements $measurements;

    public string $parcelKey;

    public TrackingData $trackingData;
}
