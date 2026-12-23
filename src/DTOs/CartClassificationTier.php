<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ShippingRateTierType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartClassificationTier extends DTO
{
    #[Required]
    public ShippingRateTierType $type;

    public bool $isMatching;

    #[Required]
    public Money $price;

    #[Required]
    public string $value;
}
