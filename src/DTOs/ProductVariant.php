<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductVariantAssets, ProductVariantAttributes, ProductVariantImages, ProductVariantPrices,
    ProductVariantRecurrencePrices
};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ProductVariant extends DTO
{
    public ProductVariantAssets $assets;

    public ProductVariantAttributes $attributes;

    public ProductVariantAvailability $availability;

    #[Required]
    public int $id;

    public ProductVariantImages $images;

    public bool $isMatchingVariant;

    public string $key;

    public Price $price;

    #[Items(max: 100)]
    public ProductVariantPrices $prices;

    public ProductVariantRecurrencePrices $recurrencePrices;

    public ScopedPrice $scopedPrice;

    public bool $scopedPriceDiscounted;

    public string $sku;
}
