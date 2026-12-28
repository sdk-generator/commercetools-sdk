<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetArray, ImageArray, ProductTailoringAttributeArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductVariantTailoring extends DTO
{
    public AssetArray $assets;

    public ProductTailoringAttributeArray $attributes;

    #[Required]
    public int $id;

    public ImageArray $images;
}
