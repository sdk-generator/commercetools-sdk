<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ZoneRateShippingRates;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZoneRate extends DTO
{
    #[Required]
    public ZoneRateShippingRates $shippingRates;

    #[Required]
    public ZoneReference $zone;
}
