<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetArray, AttributeArray, ImageArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public AssetArray $assets;

    public AttributeArray $attributes;

    #[Required]
    public string $id;

    public ImageArray $images;

    public string $key;

    #[Required]
    public ProductReference $product;

    #[Required]
    public bool $publish;

    public string $sku;

    #[Required]
    public int $variantId;
}
