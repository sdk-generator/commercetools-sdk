<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingMethodRemoveShippingRateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ShippingRateDraft $shippingRate;

    #[Required]
    public ZoneResourceIdentifier $zone;
}
