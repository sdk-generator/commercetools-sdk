<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DeliveryItemArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DeliveryItemsUpdatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $deliveryId;

    #[Required]
    public DeliveryItemArray $items;

    #[Required]
    public DeliveryItemArray $oldItems;

    public string $shippingKey;
}
