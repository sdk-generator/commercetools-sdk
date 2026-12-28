<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DeliveryItemArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetParcelItemsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public DeliveryItemArray $items;

    public string $parcelId;

    public string $parcelKey;
}
