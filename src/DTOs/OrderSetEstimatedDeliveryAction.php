<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSetEstimatedDeliveryAction extends DTO
{
    #[Required]
    public string $action;

    public EstimatedDelivery $estimatedDelivery;

    public string $shippingKey;
}
