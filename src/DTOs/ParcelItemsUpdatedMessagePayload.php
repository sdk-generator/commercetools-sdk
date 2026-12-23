<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ParcelItemsUpdatedMessagePayloadItems, ParcelItemsUpdatedMessagePayloadOldItems};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ParcelItemsUpdatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $deliveryId;

    #[Required]
    public ParcelItemsUpdatedMessagePayloadItems $items;

    #[Required]
    public ParcelItemsUpdatedMessagePayloadOldItems $oldItems;

    #[Required]
    public string $parcelId;

    public string $shippingKey;
}
