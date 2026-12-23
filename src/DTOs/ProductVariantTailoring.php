<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductVariantTailoringAssets, ProductVariantTailoringAttributes, ProductVariantTailoringImages
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductVariantTailoring extends DTO
{
    public ProductVariantTailoringAssets $assets;

    public ProductVariantTailoringAttributes $attributes;

    #[Required]
    public int $id;

    public ProductVariantTailoringImages $images;
}
