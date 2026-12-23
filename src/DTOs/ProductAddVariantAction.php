<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductAddVariantActionAssets, ProductAddVariantActionAttributes, ProductAddVariantActionImages,
    ProductAddVariantActionPrices
};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ProductAddVariantAction extends DTO
{
    #[Required]
    public string $action;

    public ProductAddVariantActionAssets $assets;

    public ProductAddVariantActionAttributes $attributes;

    public ProductAddVariantActionImages $images;

    public string $key;

    #[Items(max: 100)]
    public ProductAddVariantActionPrices $prices;

    public string $sku;

    public bool $staged;
}
