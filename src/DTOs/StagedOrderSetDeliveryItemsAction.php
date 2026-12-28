<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DeliveryItemArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetDeliveryItemsAction extends DTO
{
    #[Required]
    public string $action;

    public string $deliveryId;

    public string $deliveryKey;

    #[Required]
    public DeliveryItemArray $items;
}
