<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetDeliveryAddressAction extends DTO
{
    #[Required]
    public string $action;

    public BaseAddress $address;

    public string $deliveryId;

    public string $deliveryKey;
}
