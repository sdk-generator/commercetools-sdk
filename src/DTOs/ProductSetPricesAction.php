<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductSetPricesActionPrices;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ProductSetPricesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(max: 100)]
    public ProductSetPricesActionPrices $prices;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
