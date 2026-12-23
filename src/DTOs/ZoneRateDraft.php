<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ZoneRateDraftShippingRates;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZoneRateDraft extends DTO
{
    #[Required]
    public ZoneRateDraftShippingRates $shippingRates;

    #[Required]
    public ZoneResourceIdentifier $zone;
}
