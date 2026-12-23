<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductVariantTailoringDraftAssets, ProductVariantTailoringDraftAttributes, ProductVariantTailoringDraftImages
};
use \SDKRuntime\Models\DTO;

final class ProductVariantTailoringDraft extends DTO
{
    public ProductVariantTailoringDraftAssets $assets;

    public ProductVariantTailoringDraftAttributes $attributes;

    public int $id;

    public ProductVariantTailoringDraftImages $images;

    public string $sku;
}
