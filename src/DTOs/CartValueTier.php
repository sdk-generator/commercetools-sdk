<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ShippingRateTierType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartValueTier extends DTO
{
    #[Required]
    public ShippingRateTierType $type;

    public bool $isMatching;

    #[Required]
    public int $minimumCentAmount;

    #[Required]
    public Money $price;
}
