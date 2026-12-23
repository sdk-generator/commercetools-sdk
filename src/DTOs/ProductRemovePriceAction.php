<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductRemovePriceAction extends DTO
{
    #[Required]
    public string $action;

    public PriceDraft $price;

    #[Required]
    public string $priceId;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
