<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{DeliveryItemsUpdatedMessagePayloadItems, DeliveryItemsUpdatedMessagePayloadOldItems};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryItemsUpdatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $deliveryId;

    #[Required]
    public DeliveryItemsUpdatedMessagePayloadItems $items;

    #[Required]
    public DeliveryItemsUpdatedMessagePayloadOldItems $oldItems;

    public string $shippingKey;
}
