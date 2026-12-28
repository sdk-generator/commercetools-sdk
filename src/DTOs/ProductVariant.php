<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetArray, AttributeArray, ImageArray, PriceArray};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ProductVariant extends DTO
{
    public AssetArray $assets;

    public AttributeArray $attributes;

    public ProductVariantAvailability $availability;

    #[Required]
    public int $id;

    public ImageArray $images;

    public bool $isMatchingVariant;

    public string $key;

    public Price $price;

    #[Length(max: 100)]
    public PriceArray $prices;

    public PriceArray $recurrencePrices;

    public ScopedPrice $scopedPrice;

    public bool $scopedPriceDiscounted;

    public string $sku;
}
