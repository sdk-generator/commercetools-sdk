<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetArray, ImageArray, ProductTailoringAttributeArray};
use \SDKRuntime\Models\DTO;

final class ProductVariantTailoringDraft extends DTO
{
    public AssetArray $assets;

    public ProductTailoringAttributeArray $attributes;

    public int $id;

    public ImageArray $images;

    public string $sku;
}
