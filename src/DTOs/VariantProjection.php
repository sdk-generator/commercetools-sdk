<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AssetArray, AttributeArray, CategoryOrderHints, CategoryReferenceArray, ImageArray, LocalizedString
};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class VariantProjection extends DTO
{
    #[Required]
    public AssetArray $assets;

    #[Required]
    public AttributeArray $attributes;

    #[Required]
    public CategoryReferenceArray $categories;

    public CategoryOrderHints $categoryOrderHints;

    #[Required]
    public string $createdAt;

    #[Required]
    public bool $default;

    public LocalizedString $description;

    #[Required]
    public string $id;

    #[Required]
    public ImageArray $images;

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
