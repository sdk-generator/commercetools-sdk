<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPriceDiscountsSetUpdatedPrice extends DTO
{
    public DiscountedPrice $discounted;

    #[Required]
    public string $priceId;

    public string $sku;

    #[Required]
    public bool $staged;

    #[Required]
    public int $variantId;

    public string $variantKey;
}
