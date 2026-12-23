<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{StagedOrderAddDeliveryActionItems, StagedOrderAddDeliveryActionParcels};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderAddDeliveryAction extends DTO
{
    #[Required]
    public string $action;

    public BaseAddress $address;

    public CustomFieldsDraft $custom;

    public string $deliveryKey;

    public StagedOrderAddDeliveryActionItems $items;

    public StagedOrderAddDeliveryActionParcels $parcels;

    public string $shippingKey;
}
