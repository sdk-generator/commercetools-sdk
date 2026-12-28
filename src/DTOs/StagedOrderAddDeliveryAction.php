<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{DeliveryItemArray, ParcelDraftArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderAddDeliveryAction extends DTO
{
    #[Required]
    public string $action;

    public BaseAddress $address;

    public CustomFieldsDraft $custom;

    public string $deliveryKey;

    public DeliveryItemArray $items;

    public ParcelDraftArray $parcels;

    public string $shippingKey;
}
