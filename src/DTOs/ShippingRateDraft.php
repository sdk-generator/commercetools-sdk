<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingRateDraft\Tiers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingRateDraft extends DTO
{
    public Money $freeAbove;

    #[Required]
    public Money $price;

    public Tiers $tiers;
}
