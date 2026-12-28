<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingRateArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZoneRate extends DTO
{
    #[Required]
    public ShippingRateArray $shippingRates;

    #[Required]
    public ZoneReference $zone;
}
