<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    VariantCreatedMessagePayloadAssets, VariantCreatedMessagePayloadAttributes, VariantCreatedMessagePayloadImages
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public VariantCreatedMessagePayloadAssets $assets;

    public VariantCreatedMessagePayloadAttributes $attributes;

    #[Required]
    public string $id;

    public VariantCreatedMessagePayloadImages $images;

    public string $key;

    #[Required]
    public ProductReference $product;

    #[Required]
    public bool $publish;

    public string $sku;

    #[Required]
    public int $variantId;
}
