<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductVariantImportDraftAttributes, ProductVariantImportDraftImages, ProductVariantImportDraftPrices
};
use \SDKRuntime\Models\DTO;

final class ProductVariantImportDraft extends DTO
{
    public ProductVariantImportDraftAttributes $attributes;

    public int $id;

    public ProductVariantImportDraftImages $images;

    public ProductVariantImportDraftPrices $prices;

    public string $sku;
}
