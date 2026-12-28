<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetDraftArray, AttributeArray, ImageArray, PriceDraftArray};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ProductVariantDraft extends DTO
{
    public AssetDraftArray $assets;

    public AttributeArray $attributes;

    public ImageArray $images;

    public string $key;

    #[Length(max: 100)]
    public PriceDraftArray $prices;

    public string $sku;
}
