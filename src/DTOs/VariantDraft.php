<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetDraftArray, AttributeArray, ImageArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantDraft extends DTO
{
    public AssetDraftArray $assets;

    public AttributeArray $attributes;

    public ImageArray $images;

    public string $key;

    #[Required]
    public ProductResourceIdentifier $product;

    public bool $publish;

    public string $sku;
}
