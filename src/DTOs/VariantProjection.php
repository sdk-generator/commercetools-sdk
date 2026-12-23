<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CategoryOrderHints, LocalizedString, VariantProjectionAssets, VariantProjectionAttributes,
    VariantProjectionCategories, VariantProjectionImages
};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class VariantProjection extends DTO
{
    #[Required]
    public VariantProjectionAssets $assets;

    #[Required]
    public VariantProjectionAttributes $attributes;

    #[Required]
    public VariantProjectionCategories $categories;

    public CategoryOrderHints $categoryOrderHints;

    #[Required]
    public string $createdAt;

    #[Required]
    public bool $default;

    public LocalizedString $description;

    #[Required]
    public string $id;

    #[Required]
    public VariantProjectionImages $images;

    public string $key;

    #[Required]
    public LocalizedString $name;

    public Price $price;

    #[Required]
    public ProductReference $product;

    public string $sku;

    #[Required]
    public LocalizedString $slug;

    #[Required]
    public bool $staged;

    #[Required, Format('int32')]
    public int $variantId;

    #[Required]
    public int $version;
}
