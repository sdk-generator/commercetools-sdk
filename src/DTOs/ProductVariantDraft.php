<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductVariantDraftAssets, ProductVariantDraftAttributes, ProductVariantDraftImages, ProductVariantDraftPrices
};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ProductVariantDraft extends DTO
{
    public ProductVariantDraftAssets $assets;

    public ProductVariantDraftAttributes $attributes;

    public ProductVariantDraftImages $images;

    public string $key;

    #[Items(max: 100)]
    public ProductVariantDraftPrices $prices;

    public string $sku;
}
