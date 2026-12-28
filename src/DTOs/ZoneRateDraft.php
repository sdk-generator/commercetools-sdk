<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingRateDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZoneRateDraft extends DTO
{
    #[Required]
    public ShippingRateDraftArray $shippingRates;

    #[Required]
    public ZoneResourceIdentifier $zone;
}
