<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetArray, AttributeArray, ImageArray};
use \SDKRuntime\Models\DTO;

final class VariantData extends DTO
{
    public AssetArray $assets;

    public AttributeArray $attributes;

    public ImageArray $images;

    public string $sku;
}
