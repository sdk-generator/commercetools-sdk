<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{OrderAddDeliveryActionItems, OrderAddDeliveryActionParcels};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderAddDeliveryAction extends DTO
{
    #[Required]
    public string $action;

    public BaseAddress $address;

    public CustomFieldsDraft $custom;

    public string $deliveryKey;

    public OrderAddDeliveryActionItems $items;

    public OrderAddDeliveryActionParcels $parcels;

    public string $shippingKey;
}
