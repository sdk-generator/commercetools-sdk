<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\PriceDraftArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ProductSetPricesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(max: 100)]
    public PriceDraftArray $prices;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
