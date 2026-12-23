<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingRateTiers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingRate extends DTO
{
    public CentPrecisionMoney $freeAbove;

    public bool $isMatching;

    #[Required]
    public CentPrecisionMoney $price;

    #[Required]
    public ShippingRateTiers $tiers;
}
